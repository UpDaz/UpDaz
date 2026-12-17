<?php

namespace Tests\Feature\Jobs;

use App\Jobs\SearchConsoleReportJob;
use App\Models\Article;
use App\Models\Category;
use App\Notifications\SearchConsoleReportReady;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Structured\Response as StructuredResponse;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;
use Tests\TestCase;

class SearchConsoleReportJobTest extends TestCase
{
    use RefreshDatabase;

    private const PAGE = 'https://www.updaz.fr/articles/laravel/migrer-laravel-13';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google_search_console.site_url' => 'sc-domain:updaz.fr',
            'services.google_search_console.client_id' => 'client',
            'services.google_search_console.client_secret' => 'secret',
            'services.google_search_console.refresh_token' => 'refresh',
            'services.google_search_console.public_url' => 'https://www.updaz.fr',
        ]);

        Http::fake([
            'oauth2.googleapis.com/token' => Http::response(['access_token' => 'jeton']),
            'searchconsole.googleapis.com/webmasters/*' => function (Request $request) {
                if ($request['dimensions'] === ['page', 'query']) {
                    return Http::response(['rows' => [['keys' => [self::PAGE, 'migration laravel 13'], 'clicks' => 3, 'impressions' => 120, 'ctr' => 0.025, 'position' => 8.4]]]);
                }

                return Http::response(['rows' => [['keys' => [self::PAGE], 'clicks' => 12, 'impressions' => 400, 'ctr' => 0.03, 'position' => 9.2]]]);
            },
            'searchconsole.googleapis.com/v1/urlInspection/*' => Http::response([
                'inspectionResult' => ['indexStatusResult' => ['verdict' => 'PASS', 'coverageState' => 'Envoyée et indexée']],
            ]),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $suggestions
     */
    private function fakeAnalysis(array $suggestions = []): StructuredResponse
    {
        return new StructuredResponse(
            steps: new Collection(),
            text: '',
            structured: ['report' => '**Migrer vers Laravel 13** : position 9 à travailler.', 'suggestions' => $suggestions],
            finishReason: FinishReason::Stop,
            usage: new Usage(10, 10),
            meta: new Meta('fake', 'claude-sonnet-5'),
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function publishedArticle(string $slug, array $attributes = []): Article
    {
        return Article::factory()->create([
            'slug' => $slug,
            'category_id' => Category::factory()->create(['slug' => $slug === 'migrer-laravel-13' ? 'laravel' : "categorie-{$slug}"])->id,
            'is_published' => true,
            'published_at' => now()->subMonth(),
            ...$attributes,
        ]);
    }

    public function testSendsTheAnalystTheArticlesFiguresAndPostsItsReportOnDiscord(): void
    {
        Notification::fake();
        $fake = Prism::fake([$this->fakeAnalysis()]);

        $article = $this->publishedArticle('migrer-laravel-13', [
            'title' => 'Migrer vers Laravel 13',
            'meta_description' => 'Les étapes de la migration.',
        ]);

        SearchConsoleReportJob::dispatchSync();

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://searchconsole.googleapis.com/v1/urlInspection/index:inspect'
            && $request['inspectionUrl'] === self::PAGE
            && $request->hasHeader('Authorization', 'Bearer jeton'));

        $fake->assertRequest(function (array $requests) use ($article): void {
            $prompt = $requests[0]->prompt();

            $this->assertStringContainsString("ID {$article->id} : Migrer vers Laravel 13", $prompt);
            $this->assertStringContainsString('Meta description : Les étapes de la migration.', $prompt);
            $this->assertStringContainsString('Envoyée et indexée', $prompt);
            $this->assertStringContainsString('12 clics, 400 impressions, CTR 3.0 %, position moyenne 9.2', $prompt);
            $this->assertStringContainsString('« migration laravel 13 » (3 clics, 120 impr., pos. 8.4)', $prompt);
        });

        Notification::assertSentOnDemand(
            SearchConsoleReportReady::class,
            fn (SearchConsoleReportReady $notification): bool => $notification->report === '**Migrer vers Laravel 13** : position 9 à travailler.'
                && $notification->articlesWithSuggestions->isEmpty()
        );
        $this->assertNull($article->refresh()->ai_review);
    }

    public function testStoresTheApplicableSuggestionsOnEachArticleAndLinksThemFromDiscord(): void
    {
        Notification::fake();

        $article = $this->publishedArticle('migrer-laravel-13', ['meta_description' => 'Ancienne meta.']);
        $reviewedArticle = $this->publishedArticle('autre', ['ai_review' => [
            'score' => 90,
            'blocking_issues' => [],
            'improvements' => [],
            'seo_suggestions' => [['id' => 'old', 'problem' => 'Ancienne suggestion.', 'field' => null, 'before' => '', 'after' => '', 'choices' => []]],
        ]]);

        Prism::fake([$this->fakeAnalysis([
            [
                'article_id' => $article->id,
                'problem' => 'CTR de 2,5 % en position 8 sur « migration laravel 13 ».',
                'field' => 'meta_description',
                'after' => 'Migrer vers Laravel 13 sans casse.',
                'choices' => [],
            ],
            [
                'article_id' => $article->id,
                'problem' => 'Position 8,4 sur « migration laravel 13 ».',
                'field' => 'aucun',
                'after' => '',
                'choices' => [['label' => 'Ajouter une section', 'instruction' => 'Ajoute une section H2 sur la migration pas à pas.']],
            ],
            ['article_id' => $article->id, 'problem' => 'Sans action applicable.', 'field' => 'aucun', 'after' => '', 'choices' => []],
            ['article_id' => 999, 'problem' => 'Article inconnu.', 'field' => 'title', 'after' => 'Titre', 'choices' => []],
        ])]);

        SearchConsoleReportJob::dispatchSync();

        $suggestions = $article->refresh()->ai_review['seo_suggestions'];

        $this->assertCount(2, $suggestions);
        $this->assertSame(
            ['meta_description', 'Ancienne meta.', 'Migrer vers Laravel 13 sans casse.'],
            [$suggestions[0]['field'], $suggestions[0]['before'], $suggestions[0]['after']]
        );
        $this->assertNull($suggestions[1]['field']);
        $this->assertSame('Ajouter une section', $suggestions[1]['choices'][0]['label']);

        $this->assertTrue($article->applyAiFix($suggestions[0]['id'], $suggestions[0]['after']));
        $this->assertSame('Migrer vers Laravel 13 sans casse.', $article->refresh()->getRawOriginal('meta_description'));

        $reviewedArticle->refresh();
        $this->assertSame([], $reviewedArticle->ai_review['seo_suggestions']);
        $this->assertSame(90, $reviewedArticle->ai_review['score']);

        Notification::assertSentOnDemand(SearchConsoleReportReady::class, function (SearchConsoleReportReady $notification) use ($article): bool {
            $content = $notification->toDiscord(new AnonymousNotifiable())->body;

            return $notification->articlesWithSuggestions->pluck('id')->all() === [$article->id]
                && str_contains($content, "/admin/articles/{$article->id}/edit>) : 2 suggestions");
        });
    }
}
