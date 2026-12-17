<?php

namespace Tests\Feature\Jobs;

use App\Jobs\ApplyAiReviewChoiceJob;
use App\Models\Article;
use App\Models\WeeklyDigest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Structured\Response as StructuredResponse;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;
use RuntimeException;
use Tests\TestCase;

class ApplyAiReviewChoiceJobTest extends TestCase
{
    use RefreshDatabase;

    private function reviewedArticle(): Article
    {
        return Article::factory()->create([
            'content' => "## Savoir communautaire\n\nSection vague." . WeeklyDigest::SOURCES_SEPARATOR . '- [Source](https://example.com)',
            'ai_review' => [
                'score' => 72,
                'blocking_issues' => [],
                'improvements' => [
                    [
                        'id' => 'section-vague',
                        'problem' => 'La section « Savoir communautaire » est vague.',
                        'field' => null,
                        'before' => '',
                        'after' => '',
                        'choices' => [
                            ['label' => 'Réécrire la section', 'instruction' => 'Réécrire la section « Savoir communautaire ».'],
                            ['label' => 'Supprimer la section', 'instruction' => 'Supprimer la section « Savoir communautaire ».'],
                        ],
                    ],
                    ['id' => 'autre', 'problem' => 'Autre problème.', 'field' => null, 'before' => '', 'after' => '', 'choices' => []],
                ],
                'auto_revised' => false,
                'reviewed_at' => now()->toIso8601String(),
            ],
        ]);
    }

    public function testAppliesTheChosenActionKeepsTheSourcesAndDropsTheIssue(): void
    {
        $fake = Prism::fake([
            new StructuredResponse(
                steps: new Collection(),
                text: '',
                structured: ['content' => "## Conclusion\n\nSection supprimée."],
                finishReason: FinishReason::Stop,
                usage: new Usage(10, 10),
                meta: new Meta('fake', 'claude-sonnet-5'),
            ),
        ]);

        $article = $this->reviewedArticle();

        (new ApplyAiReviewChoiceJob($article, 'section-vague', 1))->handle();

        $article->refresh();

        $this->assertSame("## Conclusion\n\nSection supprimée." . WeeklyDigest::SOURCES_SEPARATOR . '- [Source](https://example.com)', $article->getRawOriginal('content'));
        $this->assertSame(['autre'], array_column($article->ai_review['improvements'], 'id'));

        $fake->assertRequest(function (array $requests): void {
            $this->assertStringContainsString('Supprimer la section « Savoir communautaire ».', $requests[0]->prompt());
            $this->assertStringNotContainsString('https://example.com', $requests[0]->prompt());
        });
    }

    public function testRefusesAnIssueThatIsAlreadySolved(): void
    {
        Prism::fake();

        $article = $this->reviewedArticle();

        $this->expectException(RuntimeException::class);

        (new ApplyAiReviewChoiceJob($article, 'deja-corrige', 0))->handle();
    }
}
