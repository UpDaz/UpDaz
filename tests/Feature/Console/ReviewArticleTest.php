<?php

namespace Tests\Feature\Console;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Structured\Response as StructuredResponse;
use Prism\Prism\Testing\TextResponseFake;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;
use RuntimeException;
use Tests\TestCase;

class ReviewArticleTest extends TestCase
{
    use RefreshDatabase;

    public function testStoresTheReviewWithoutChangingTheArticleNorNotifying(): void
    {
        Notification::fake();
        $fake = Prism::fake([
            TextResponseFake::make()->withText('Aucun fait hors sources.'),
            new StructuredResponse(
                steps: new Collection(),
                text: '',
                structured: ['score' => 40, 'blocking_issues' => [$this->issue('Fait non sourcé.')], 'improvements' => []],
                finishReason: FinishReason::Stop,
                usage: new Usage(10, 10),
                meta: new Meta('fake', 'claude-sonnet-5'),
            ),
        ]);

        $article = Article::factory()->create(['title' => 'Titre écrit à la main']);

        $this->artisan('articles:review', ['article' => $article->id])
            ->expectsOutputToContain('Note : 40/100.')
            ->assertExitCode(0);

        $article->refresh();

        $fake->assertCallCount(2);
        $this->assertSame('Titre écrit à la main', $article->title);
        $this->assertSame(40, $article->ai_review['score']);
        Notification::assertNothingSent();
    }

    public function testNotifiesTheAdminInThePanelOnceDone(): void
    {
        Prism::fake([
            TextResponseFake::make()->withText('Aucun fait hors sources.'),
            new StructuredResponse(
                steps: new Collection(),
                text: '',
                structured: [
                    'score' => 72,
                    'blocking_issues' => [$this->issue('Fait non sourcé.')],
                    'improvements' => [$this->issue('H2 vague.'), $this->issue('Intro longue.')],
                ],
                finishReason: FinishReason::Stop,
                usage: new Usage(10, 10),
                meta: new Meta('fake', 'claude-sonnet-5'),
            ),
        ]);

        $admin = User::factory()->create();
        $article = Article::factory()->create(['title' => 'Mon article']);

        $this->artisan('articles:review', ['article' => $article->id, '--notify' => $admin->id])->assertExitCode(0);

        $notification = $admin->notifications()->sole();

        $this->assertSame('Relecture IA terminée : 72/100', $notification->data['title']);
        $this->assertSame('« Mon article » : 1 bloquant, 2 améliorations.', $notification->data['body']);
        $this->assertSame('warning', $notification->data['status']);
    }

    public function testFailsAndNotifiesTheAdminWhenTheReviewFails(): void
    {
        Prism::shouldReceive('structured')->andThrow(new RuntimeException('API indisponible'));

        $admin = User::factory()->create();
        $article = Article::factory()->create();

        $this->artisan('articles:review', ['article' => $article->id, '--notify' => $admin->id])->assertExitCode(1);

        $this->assertSame('La relecture IA a échoué', $admin->notifications()->sole()->data['title']);
    }

    /**
     * @return array{problem: string, field: string, before: string, after: string}
     */
    private function issue(string $problem): array
    {
        return ['problem' => $problem, 'field' => 'aucun', 'before' => '', 'after' => ''];
    }

    public function testFailsWhenTheArticleDoesNotExist(): void
    {
        $this->artisan('articles:review', ['article' => 999])->assertExitCode(1);
    }
}
