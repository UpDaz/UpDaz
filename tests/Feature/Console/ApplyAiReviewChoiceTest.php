<?php

namespace Tests\Feature\Console;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Prism\Prism\Facades\Prism;
use Tests\TestCase;

class ApplyAiReviewChoiceTest extends TestCase
{
    use RefreshDatabase;

    public function testReleasesThePageLockEvenWhenTheCorrectionFails(): void
    {
        Prism::fake();

        $article = Article::factory()->create([
            'ai_review' => ['score' => 70, 'blocking_issues' => [], 'improvements' => [], 'auto_revised' => false, 'reviewed_at' => now()->toIso8601String()],
        ]);
        $article->lockForAiCorrection();

        $this->artisan('articles:apply-ai-choice', ['article' => $article->id, 'issue' => 'deja-corrige', 'choice' => 0])
            ->assertFailed();

        $this->assertFalse($article->isLockedByAiCorrection());
    }
}
