<?php

namespace Tests\Feature\Jobs;

use App\Jobs\ReviewArticleDraftJob;
use App\Models\Article;
use App\Models\Category;
use App\Models\RawArticle;
use App\Models\WeeklyDigest;
use App\Notifications\DraftReadyForReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Structured\Response as StructuredResponse;
use Prism\Prism\Testing\TextResponseFake;
use Prism\Prism\Text\Response as TextResponse;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;
use RuntimeException;
use Tests\TestCase;

class ReviewArticleDraftJobTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['blog.review_min_score' => 80]);
    }

    private function fakeFactCheck(string $report = 'Aucun fait hors sources.'): TextResponse
    {
        return TextResponseFake::make()->withText($report);
    }

    /**
     * @param  array<int, string>  $blockingIssues
     * @param  array<int, string>  $improvements
     */
    private function fakeReview(int $score, array $blockingIssues = [], array $improvements = []): StructuredResponse
    {
        return $this->structured([
            'score' => $score,
            'blocking_issues' => array_map($this->issueWithoutFix(...), $blockingIssues),
            'improvements' => array_map($this->issueWithoutFix(...), $improvements),
        ]);
    }

    /**
     * @return array{problem: string, field: string, before: string, after: string}
     */
    private function issueWithoutFix(string $problem): array
    {
        return ['problem' => $problem, 'field' => 'aucun', 'before' => '', 'after' => '', 'choices' => []];
    }

    /**
     * @param  array<int, array<string, mixed>>  $issues
     * @return array<int, array<string, mixed>>
     */
    private function withoutIds(array $issues): array
    {
        return array_map(fn (array $issue): array => Arr::except($issue, 'id'), $issues);
    }

    private function fakeRevisedArticle(): StructuredResponse
    {
        return $this->structured([
            'title' => 'Titre corrigé',
            'catch_phrase' => 'Accroche corrigée.',
            'meta_description' => 'Meta description corrigée.',
            'slug' => 'titre-corrige',
            'content' => "## Introduction\n\nContenu corrigé.",
            'tags' => ['ia'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $structured
     */
    private function structured(array $structured): StructuredResponse
    {
        return new StructuredResponse(
            steps: new Collection(),
            text: '',
            structured: $structured,
            finishReason: FinishReason::Stop,
            usage: new Usage(10, 10),
            meta: new Meta('fake', 'claude-sonnet-5'),
        );
    }

    private function draftWithDigest(): Article
    {
        $rawArticle = RawArticle::factory()->analyzed()->create([
            'url' => 'https://example.com/source',
            'content' => 'Texte complet de la source avec un chiffre précis : 42 %.',
        ]);

        $article = Article::factory()->create([
            'title' => 'Titre initial',
            'content' => "## Introduction\n\nContenu initial." . WeeklyDigest::SOURCES_SEPARATOR . '- source',
            'is_published' => false,
            'generated_by_agent' => true,
        ]);

        WeeklyDigest::factory()->create([
            'post_id' => $article->id,
            'raw_article_ids' => [$rawArticle->id],
        ]);

        return $article;
    }

    public function testStoresAGoodReviewAndAsksTheEditorWithoutRevising(): void
    {
        Notification::fake();
        $fake = Prism::fake([$this->fakeFactCheck(), $this->fakeReview(88, improvements: ['Ajouter un tableau comparatif.'])]);

        $article = $this->draftWithDigest();

        (new ReviewArticleDraftJob($article))->handle();

        $article->refresh();

        $this->assertSame('Titre initial', $article->title);
        $this->assertSame(88, $article->ai_review['score']);
        $this->assertSame([], $article->ai_review['blocking_issues']);
        $this->assertSame([
            ['problem' => 'Ajouter un tableau comparatif.', 'field' => null, 'before' => '', 'after' => '', 'choices' => []],
        ], $this->withoutIds($article->ai_review['improvements']));
        $this->assertFalse($article->ai_review['auto_revised']);
        $this->assertTrue(now()->isSameMinute($article->ai_review['reviewed_at']));

        $fake->assertCallCount(2);
        $fake->assertRequest(function (array $requests): void {
            $prompt = $requests[1]->prompt();

            $this->assertStringContainsString('Texte complet de la source avec un chiffre précis : 42 %.', $prompt);
            $this->assertStringContainsString('Contenu initial.', $prompt);
            $this->assertStringNotContainsString('## Sources', $prompt);
        });

        Notification::assertSentOnDemand(DraftReadyForReview::class);
    }

    public function testKeepsTheSearchConsoleSuggestionsOfAPreviousReview(): void
    {
        Notification::fake();
        Prism::fake([$this->fakeFactCheck(), $this->fakeReview(88)]);

        $article = $this->draftWithDigest();
        $suggestion = ['id' => 'seo-0', 'problem' => 'Ajouter une section sur la requête « laravel 13 ».', 'field' => null, 'before' => '', 'after' => '', 'choices' => []];
        $article->update(['ai_review' => ['seo_suggestions' => [$suggestion], 'seo_suggested_at' => '2026-12-14T07:30:00+00:00']]);

        (new ReviewArticleDraftJob($article))->handle();

        $article->refresh();

        $this->assertSame(88, $article->ai_review['score']);
        $this->assertSame([$suggestion], $article->ai_review['seo_suggestions']);
        $this->assertSame('2026-12-14T07:30:00+00:00', $article->ai_review['seo_suggested_at']);
    }

    public function testRevisesOnceWhenTheReviewFindsABlockingIssue(): void
    {
        Notification::fake();
        $fake = Prism::fake([
            $this->fakeFactCheck(),
            $this->fakeReview(92, blockingIssues: ['Le chiffre "40 %" n\'apparaît dans aucune source.']),
            $this->fakeRevisedArticle(),
            $this->fakeReview(90),
        ]);

        $article = $this->draftWithDigest();

        (new ReviewArticleDraftJob($article))->handle();

        $article->refresh();

        $this->assertSame('Titre corrigé', $article->title);
        $this->assertSame(90, $article->ai_review['score']);
        $this->assertTrue($article->ai_review['auto_revised']);

        $fake->assertCallCount(4);
        $fake->assertRequest(function (array $requests): void {
            $this->assertStringContainsString('Bloquant : Le chiffre "40 %" n\'apparaît dans aucune source.', $requests[2]->prompt());
        });

        Notification::assertSentOnDemandTimes(DraftReadyForReview::class, 1);
    }

    public function testRevisesOnceWhenTheScoreIsBelowTheThreshold(): void
    {
        Notification::fake();
        $fake = Prism::fake([
            $this->fakeFactCheck(),
            $this->fakeReview(60, improvements: ['Le premier H2 est vague.']),
            $this->fakeRevisedArticle(),
            $this->fakeReview(70),
        ]);

        $article = $this->draftWithDigest();

        (new ReviewArticleDraftJob($article))->handle();

        $fake->assertCallCount(4);
        $this->assertSame(70, $article->refresh()->ai_review['score']);
    }

    public function testNeverRevisesAutomaticallyWhenNotAllowed(): void
    {
        Notification::fake();
        $fake = Prism::fake([$this->fakeFactCheck(), $this->fakeReview(40, blockingIssues: ['Expérience inventée.'])]);

        $article = $this->draftWithDigest();

        (new ReviewArticleDraftJob($article, allowsAutomaticRevision: false))->handle();

        $fake->assertCallCount(2);
        $this->assertSame('Titre initial', $article->refresh()->title);
        $this->assertFalse($article->ai_review['auto_revised']);
    }

    public function testKeepsAFixOnlyWhenItsPassageAppearsOnceInTheField(): void
    {
        Notification::fake();
        Prism::fake([
            $this->fakeFactCheck(),
            $this->structured([
                'score' => 85,
                'blocking_issues' => [],
                'improvements' => [
                    ['problem' => 'Introduction vague.', 'field' => 'content', 'before' => 'Contenu initial.', 'after' => 'Contenu précis.'],
                    ['problem' => 'Passage inventé.', 'field' => 'content', 'before' => 'Phrase absente.', 'after' => 'Autre.'],
                    ['problem' => 'Titre trop long.', 'field' => 'title', 'before' => '', 'after' => 'Titre court'],
                    ['problem' => 'Meta description absente.', 'field' => 'meta_description', 'before' => 'Accroche affichée à sa place', 'after' => 'Nouvelle meta description.'],
                    ['problem' => 'Accroche à revoir.', 'field' => 'catch_phrase', 'before' => '', 'after' => '  '],
                ],
            ]),
        ]);

        $article = $this->draftWithDigest();
        $article->update(['meta_description' => null]);

        (new ReviewArticleDraftJob($article))->handle();

        $improvements = $this->withoutIds($article->refresh()->ai_review['improvements']);

        $this->assertSame(['problem' => 'Introduction vague.', 'field' => 'content', 'before' => 'Contenu initial.', 'after' => 'Contenu précis.', 'choices' => []], $improvements[0]);
        $this->assertSame(['problem' => 'Passage inventé.', 'field' => null, 'before' => '', 'after' => '', 'choices' => []], $improvements[1]);
        $this->assertSame(['problem' => 'Titre trop long.', 'field' => 'title', 'before' => 'Titre initial', 'after' => 'Titre court', 'choices' => []], $improvements[2]);
        $this->assertSame(['problem' => 'Meta description absente.', 'field' => 'meta_description', 'before' => '', 'after' => 'Nouvelle meta description.', 'choices' => []], $improvements[3]);
        $this->assertNull($improvements[4]['field']);
    }

    public function testShowsTheReviewerTheStoredValuesRatherThanTheirFallbacks(): void
    {
        Notification::fake();
        $fake = Prism::fake([$this->fakeFactCheck(), $this->fakeReview(90)]);

        $article = $this->draftWithDigest();
        $article->update(['catch_phrase' => 'Accroche de l\'article.', 'meta_description' => null]);

        (new ReviewArticleDraftJob($article))->handle();

        $fake->assertRequest(function (array $requests): void {
            $this->assertStringContainsString('Meta description : (vide)', $requests[1]->prompt());
        });
    }

    public function testGivesEachIssueAnIdAndKeepsAtMostThreeCompleteChoices(): void
    {
        Notification::fake();
        Prism::fake([
            $this->fakeFactCheck(),
            $this->structured([
                'score' => 85,
                'blocking_issues' => [],
                'improvements' => [
                    [
                        'problem' => 'Section vague.',
                        'field' => 'aucun',
                        'before' => '',
                        'after' => '',
                        'choices' => [
                            ['label' => 'Réécrire la section', 'instruction' => 'Réécrire la section X.'],
                            ['label' => 'Sans consigne', 'instruction' => ''],
                            ['label' => 'Fusionner la section', 'instruction' => 'Fusionner X dans Y.'],
                            ['label' => 'Supprimer la section', 'instruction' => 'Supprimer X.'],
                            ['label' => 'Déplacer la section', 'instruction' => 'Déplacer X.'],
                        ],
                    ],
                ],
            ]),
        ]);

        $article = $this->draftWithDigest();

        (new ReviewArticleDraftJob($article))->handle();

        $issue = $article->refresh()->ai_review['improvements'][0];

        $this->assertNotEmpty($issue['id']);
        $this->assertSame(['Réécrire la section', 'Fusionner la section', 'Supprimer la section'], array_column($issue['choices'], 'label'));
    }

    public function testShowsTheReviewerTheOnlineArticlesItMayLinkToButNotItself(): void
    {
        Notification::fake();
        $fake = Prism::fake([$this->fakeFactCheck(), $this->fakeReview(90)]);

        $category = Category::factory()->create();
        $online = Article::factory()->create(['category_id' => $category->id, 'is_published' => true, 'published_at' => now()->subWeek()]);
        $article = $this->draftWithDigest();
        $article->update(['category_id' => $category->id, 'is_published' => true, 'published_at' => now()->subDay()]);

        (new ReviewArticleDraftJob($article))->handle();

        $fake->assertRequest(function (array $requests) use ($online, $article): void {
            $this->assertStringContainsString("<articles_publies>\n- {$online->frontendUrl()} :", $requests[1]->prompt());
            $this->assertStringNotContainsString($article->frontendUrl(), $requests[1]->prompt());
        });
    }

    public function testChecksUnsourcedFactsOnlineAndGivesTheReportToTheReviewer(): void
    {
        Notification::fake();
        $fake = Prism::fake([
            $this->fakeFactCheck('- « Laravel 13 » : CONTREDIT. La dernière version est Laravel 12. https://laravel.com/docs'),
            $this->fakeReview(90),
        ]);

        (new ReviewArticleDraftJob($this->draftWithDigest()))->handle();

        $fake->assertRequest(function (array $requests): void {
            $this->assertSame('web_search', $requests[0]->providerTools()[0]->name);
            $this->assertStringContainsString('Contenu initial.', $requests[0]->prompt());
            $this->assertStringContainsString("<verification>\n- « Laravel 13 » : CONTREDIT.", $requests[1]->prompt());
        });
    }

    public function testStillReviewsWhenTheFactCheckFails(): void
    {
        Notification::fake();
        $fake = Prism::fake([$this->fakeFactCheck(''), $this->fakeReview(90)]);

        (new ReviewArticleDraftJob($this->draftWithDigest()))->handle();

        $fake->assertRequest(function (array $requests): void {
            $this->assertStringContainsString("<verification>\nVérification indisponible.\n</verification>", $requests[1]->prompt());
        });
    }

    public function testStillAsksTheEditorWhenTheReviewFails(): void
    {
        Notification::fake();
        Prism::shouldReceive('structured')->andThrow(new RuntimeException('API indisponible'));

        $article = $this->draftWithDigest();

        (new ReviewArticleDraftJob($article))->handle();

        $this->assertNull($article->refresh()->ai_review);
        Notification::assertSentOnDemand(DraftReadyForReview::class);
    }
}
