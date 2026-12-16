<?php

namespace App\Jobs;

use App\AI\Agents\ArticleEditorAgent;
use App\Models\Article;
use App\Models\WeeklyDigest;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;
use RuntimeException;

/**
 * Applies one of the actions the AI reviewer proposed for an issue, picked
 * by the editor in the admin panel: corrections that are not a plain text
 * replacement (merge a section, remove an image...). Only the content is
 * rewritten, its "Sources" block is kept as is.
 */
class ApplyAiReviewChoiceJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Article $article,
        public readonly string $issueId,
        public readonly int $choiceIndex,
    ) {
    }

    /**
     * @throws RuntimeException when the issue or its choice is gone, or the AI answers nothing
     */
    public function handle(): void
    {
        $issue = $this->article->aiReviewIssue($this->issueId)
            ?? throw new RuntimeException('Problème introuvable : il a déjà été corrigé ou la relecture a été relancée.');

        $choice = $issue['choices'][$this->choiceIndex]
            ?? throw new RuntimeException('Action introuvable pour ce problème.');

        notice('[ApplyAiReviewChoiceJob] Démarrage', [
            'article_id' => $this->article->id,
            'issue_id' => $this->issueId,
            'choice' => $choice['label'],
        ]);

        $rawContent = $this->article->aiFixableText('content');
        $sourcesBlock = Str::contains($rawContent, WeeklyDigest::SOURCES_SEPARATOR)
            ? WeeklyDigest::SOURCES_SEPARATOR . Str::after($rawContent, WeeklyDigest::SOURCES_SEPARATOR)
            : '';
        $content = Str::before($rawContent, WeeklyDigest::SOURCES_SEPARATOR);

        $schema = new ObjectSchema('article', 'Article corrigé', [
            new StringSchema('content', 'Le contenu complet après correction, sans H1 ni section Sources'),
        ], ['content']);

        $brief = WeeklyDigest::query()->where('post_id', $this->article->id)->first()?->writerBrief()
            ?? 'Aucun brief fourni.';

        $result = (new ArticleEditorAgent())
            ->withSchema($schema)
            ->prompt(<<<PROMPT
            <consigne>
            {$choice['instruction']}
            </consigne>

            <probleme>
            {$issue['problem']}
            </probleme>

            <article>
            Titre : {$this->article->title}

            {$content}
            </article>

            <brief>
            {$brief}
            </brief>
            PROMPT);

        $correctedContent = trim((string) ($result->content ?? ''));

        if ($correctedContent === '') {
            throw new RuntimeException('L\'IA n\'a renvoyé aucun contenu.');
        }

        $this->article->update([
            'content' => $correctedContent . $sourcesBlock,
            'ai_review' => $this->article->aiReviewWithout($this->issueId),
        ]);

        notice('[ApplyAiReviewChoiceJob] Correction appliquée', [
            'article_id' => $this->article->id,
            'issue_id' => $this->issueId,
        ]);
    }
}
