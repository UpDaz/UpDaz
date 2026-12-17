<?php

namespace App\Jobs;

use App\AI\Agents\ArticleReviewerAgent;
use App\AI\Agents\FactCheckerAgent;
use App\Models\Article;
use App\Models\RawArticle;
use App\Models\WeeklyDigest;
use App\Notifications\DraftReadyForReview;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\EnumSchema;
use Prism\Prism\Schema\NumberSchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;
use Throwable;

/**
 * Checks online the facts its sources do not back, scores a generated draft
 * against both before the editor sees it, fixes it once automatically when it falls short, then asks for the
 * editor's review on Discord. A failing review never blocks that request.
 */
class ReviewArticleDraftJob implements ShouldQueue
{
    use Queueable;

    /**
     * Enum sentinel for an issue without a local fix (see the matching
     * comment in AnalyzeAndGroupArticlesJob on nullable enums).
     */
    private const NO_FIX = 'aucun';

    private const FACT_CHECK_UNAVAILABLE = 'Vérification indisponible.';

    public function __construct(
        public readonly Article $article,
        public readonly bool $allowsAutomaticRevision = true,
        public readonly bool $notifiesEditor = true,
    ) {
    }

    public function handle(): void
    {
        $factCheck = $this->factCheck();
        $review = $this->review($factCheck);

        if ($this->needsAutomaticRevision($review)) {
            $review = $this->reviseThenReviewAgain($review, $factCheck);
        }

        $searchConsoleSuggestions = Arr::only($this->article->ai_review ?? [], ['seo_suggestions', 'seo_suggested_at']);

        $this->article->update(['ai_review' => [...($review ?? []), ...$searchConsoleSuggestions] ?: null]);

        if (! $this->notifiesEditor) {
            return;
        }

        try {
            Notification::route('discord', config('blog.discord_channel_id'))
                ->notify(new DraftReadyForReview($this->article));
        } catch (Throwable $e) {
            warning('[ReviewArticleDraftJob] Échec d\'envoi de la demande de relecture Discord', [
                'article_id' => $this->article->id,
                'error' => $e->getMessage(),
            ]);

            return;
        }

        notice('[ReviewArticleDraftJob] Demande de relecture envoyée', [
            'article_id' => $this->article->id,
            'score' => $review['score'] ?? null,
        ]);
    }

    /**
     * Runs once per job: the revision only fixes what the review reported,
     * so a fact it adds afterwards is unchecked and the reviewer blocks it.
     */
    private function factCheck(): string
    {
        try {
            $report = trim((string) (new FactCheckerAgent())->prompt($this->brief())->text);
        } catch (Throwable $e) {
            warning('[ReviewArticleDraftJob] Échec de la vérification des faits', [
                'article_id' => $this->article->id,
                'error' => $e->getMessage(),
            ]);

            return self::FACT_CHECK_UNAVAILABLE;
        }

        return $report !== '' ? $report : self::FACT_CHECK_UNAVAILABLE;
    }

    /**
     * @return ?array{score: int, blocking_issues: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, improvements: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, auto_revised: bool, reviewed_at: string}
     */
    private function review(string $factCheck): ?array
    {
        $schema = new ObjectSchema('review', 'Relecture d\'article', [
            new NumberSchema('score', 'Note entière sur 100'),
            new ArraySchema('blocking_issues', 'Problèmes bloquants, vide s\'il n\'y en a pas', $this->issueSchema('issue')),
            new ArraySchema('improvements', 'Au plus 5 améliorations, vide s\'il n\'y en a pas', $this->issueSchema('improvement')),
        ], ['score', 'blocking_issues', 'improvements']);

        try {
            $result = (new ArticleReviewerAgent())
                ->withSchema($schema)
                ->prompt("{$this->brief()}\n\n<verification>\n{$factCheck}\n</verification>");
        } catch (Throwable $e) {
            warning('[ReviewArticleDraftJob] Échec de la relecture IA', [
                'article_id' => $this->article->id,
                'error' => $e->getMessage(),
            ]);

            return null;
        }

        return [
            'score' => max(0, min(100, (int) round((float) ($result->score ?? 0)))),
            'blocking_issues' => $this->cleanIssues($result->blocking_issues ?? []),
            'improvements' => $this->cleanIssues($result->improvements ?? []),
            'auto_revised' => false,
            'reviewed_at' => now()->toIso8601String(),
        ];
    }

    /**
     * @param  ?array{score: int, blocking_issues: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, improvements: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, auto_revised: bool, reviewed_at: string}  $review
     */
    private function needsAutomaticRevision(?array $review): bool
    {
        if (! $this->allowsAutomaticRevision) {
            return false;
        }

        if ($review === null) {
            return false;
        }

        if ($review['blocking_issues'] !== []) {
            return true;
        }

        return $review['score'] < (int) config('blog.review_min_score', 80);
    }

    /**
     * A single pass: the second review is shown to the editor as is, so a
     * draft can never loop between the writer and the reviewer.
     *
     * @param  array{score: int, blocking_issues: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, improvements: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, auto_revised: bool, reviewed_at: string}  $review
     * @return ?array{score: int, blocking_issues: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, improvements: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, auto_revised: bool, reviewed_at: string}
     */
    private function reviseThenReviewAgain(array $review, string $factCheck): ?array
    {
        notice('[ReviewArticleDraftJob] Révision automatique', [
            'article_id' => $this->article->id,
            'score' => $review['score'],
            'bloquants' => count($review['blocking_issues']),
        ]);

        try {
            (new ReviseSeoArticleJob($this->article, $this->revisionFeedback($review), isAutomatic: true))->handle();
        } catch (Throwable $e) {
            warning('[ReviewArticleDraftJob] Échec de la révision automatique', [
                'article_id' => $this->article->id,
                'error' => $e->getMessage(),
            ]);

            return $review;
        }

        $secondReview = $this->review($factCheck);

        if ($secondReview === null) {
            return null;
        }

        return [...$secondReview, 'auto_revised' => true];
    }

    /**
     * @param  array{score: int, blocking_issues: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, improvements: array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>, auto_revised: bool, reviewed_at: string}  $review
     */
    private function revisionFeedback(array $review): string
    {
        $issues = collect($review['blocking_issues'])
            ->map(fn (array $issue): string => "- Bloquant : {$issue['problem']}")
            ->merge(collect($review['improvements'])->map(fn (array $improvement): string => "- {$improvement['problem']}"))
            ->implode("\n");

        return "Corrige les problèmes relevés par la relecture, sans rien changer d'autre :\n{$issues}";
    }

    private function brief(): string
    {
        $digest = WeeklyDigest::query()->where('post_id', $this->article->id)->first();

        $content = Str::before((string) $this->article->getRawOriginal('content'), WeeklyDigest::SOURCES_SEPARATOR);

        $sources = collect($digest?->rawArticles() ?? [])
            ->map(fn (RawArticle $rawArticle): string => <<<SOURCE
                <source>
                Titre : {$rawArticle->title}
                Média : {$rawArticle->source?->name}
                URL : {$rawArticle->url}
                Texte : {$rawArticle->promptText()}
                </source>
                SOURCE)
            ->implode("\n");

        $experience = $digest?->experienceBrief() ?? 'Aucune expérience fournie.';

        return <<<BRIEF
        <article>
        Titre : {$this->storedValue('title')}
        Accroche : {$this->storedValue('catch_phrase')}
        Meta description : {$this->storedValue('meta_description')}
        Slug : {$this->storedValue('slug')}

        {$content}
        </article>

        <sources>
        {$sources}
        </sources>

        <experience>
        {$experience}
        </experience>

        <articles_publies>
        {$this->internalLinks()}
        </articles_publies>
        BRIEF;
    }

    private function issueSchema(string $name): ObjectSchema
    {
        return new ObjectSchema($name, 'Problème et sa correction', [
            new StringSchema('problem', 'Le problème, en une phrase actionnable'),
            new EnumSchema(
                'field',
                'Le champ à corriger, ou "' . self::NO_FIX . '" si la correction ne se résume pas au remplacement d\'un passage',
                [...Article::AI_FIXABLE_FIELDS, self::NO_FIX],
            ),
            new StringSchema('before', 'Pour content : le passage exact à remplacer, recopié tel quel ; vide pour les autres champs et avec "' . self::NO_FIX . '"'),
            new StringSchema('after', 'Pour content : le texte qui remplace ce passage ; pour les autres champs : leur nouvelle valeur complète ; vide avec "' . self::NO_FIX . '"'),
            new ArraySchema('choices', 'Les actions possibles sur le contenu, 3 au plus, vide si la correction textuelle suffit', new ObjectSchema('choice', 'Action', [
                new StringSchema('label', 'Libellé du bouton : 2 à 5 mots commençant par un verbe à l\'infinitif'),
                new StringSchema('instruction', 'Consigne précise pour l\'éditeur IA : l\'élément visé et le résultat attendu'),
            ], ['label', 'instruction'])),
        ], ['problem', 'field', 'before', 'after', 'choices']);
    }

    /**
     * The value as stored, not as accessors read it: an empty meta
     * description otherwise shows up as the catch phrase it falls back to.
     */
    private function internalLinks(): string
    {
        return Article::internalLinksBrief([$this->article->id]);
    }

    private function storedValue(string $field): string
    {
        return $this->article->aiFixableText($field) ?: '(vide)';
    }

    /**
     * @param  array<int, mixed>  $items
     * @return array<int, array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>
     */
    private function cleanIssues(array $items): array
    {
        return collect($items)
            ->map(fn (mixed $item): array => $this->cleanIssue((array) $item))
            ->filter(fn (array $issue): bool => $issue['problem'] !== '')
            ->values()
            ->all();
    }

    /**
     * Keeps a fix only when it can be applied as is (see Article::applyAiFix()):
     * a short field is rewritten whole, from its stored value; a content fix
     * needs its passage to appear exactly once.
     *
     * @param  array<string, mixed>  $item
     * @return array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}
     */
    private function cleanIssue(array $item): array
    {
        $issue = [
            'id' => Str::lower(Str::random(12)),
            'problem' => trim((string) ($item['problem'] ?? '')),
            'field' => null,
            'before' => '',
            'after' => '',
            'choices' => $this->cleanChoices($item['choices'] ?? []),
        ];

        $field = $item['field'] ?? null;

        if (! in_array($field, Article::AI_FIXABLE_FIELDS, true)) {
            return $issue;
        }

        $after = (string) ($item['after'] ?? '');
        $rejectionReason = $this->fixRejectionReason($field, (string) ($item['before'] ?? ''), $after);

        if ($rejectionReason !== null) {
            debug('[ReviewArticleDraftJob] Correction écartée', [
                'article_id' => $this->article->id,
                'field' => $field,
                'reason' => $rejectionReason,
                'problem' => $issue['problem'],
            ]);

            return $issue;
        }

        return [
            ...$issue,
            'field' => $field,
            'before' => Article::isAiWholeValueField($field) ? $this->article->aiFixableText($field) : (string) $item['before'],
            'after' => $after,
        ];
    }

    /**
     * @param  array<int, mixed>  $choices
     * @return array<int, array{label: string, instruction: string}>
     */
    private function cleanChoices(array $choices): array
    {
        return collect($choices)
            ->map(fn (mixed $choice): array => [
                'label' => Str::limit(trim((string) (((array) $choice)['label'] ?? '')), 40, '…'),
                'instruction' => trim((string) (((array) $choice)['instruction'] ?? '')),
            ])
            ->filter(fn (array $choice): bool => $choice['label'] !== '' && $choice['instruction'] !== '')
            ->take(3)
            ->values()
            ->all();
    }

    private function fixRejectionReason(string $field, string $before, string $after): ?string
    {
        if (Article::isAiWholeValueField($field)) {
            return trim($after) === '' ? 'nouvelle valeur vide' : null;
        }

        if ($before === '') {
            return 'passage à remplacer vide';
        }

        return match (substr_count($this->article->aiFixableText($field), $before)) {
            0 => 'passage introuvable dans le champ',
            1 => null,
            default => 'passage présent plusieurs fois',
        };
    }
}
