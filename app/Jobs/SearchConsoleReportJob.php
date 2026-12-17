<?php

namespace App\Jobs;

use App\AI\Agents\SearchConsoleAnalystAgent;
use App\Models\Article;
use App\Notifications\SearchConsoleReportReady;
use App\Services\SearchConsole;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\EnumSchema;
use Prism\Prism\Schema\NumberSchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;

/**
 * Weekly Search Console follow-up of published articles: indexing state
 * and the last 28 days against the 28 before, read by the AI analyst. Its
 * report goes to Discord, its suggestions to each article's `ai_review`,
 * where the admin panel applies them in one click (see AiReviewFieldset).
 */
class SearchConsoleReportJob implements ShouldQueue
{
    use Queueable;

    /**
     * Search Console figures lag a few days behind.
     */
    private const DATA_DELAY_DAYS = 3;

    private const PERIOD_DAYS = 28;

    private const TOP_QUERIES_PER_ARTICLE = 5;

    private const MAX_SUGGESTIONS_PER_ARTICLE = 3;

    /**
     * Enum sentinel for a suggestion without a field rewrite (see the
     * matching comment in AnalyzeAndGroupArticlesJob on nullable enums).
     */
    private const NO_FIX = 'aucun';

    /**
     * The fields a suggestion rewrites whole. The content changes through
     * the AI editor instead (see ApplyAiReviewChoiceJob).
     */
    private const REWRITABLE_FIELDS = ['title', 'meta_description'];

    public function handle(SearchConsole $searchConsole): void
    {
        notice('[SearchConsoleReportJob] Démarrage');

        $currentEnd = now()->subDays(self::DATA_DELAY_DAYS);
        $currentStart = $currentEnd->copy()->subDays(self::PERIOD_DAYS - 1);
        $previousEnd = $currentStart->copy()->subDay();
        $previousStart = $previousEnd->copy()->subDays(self::PERIOD_DAYS - 1);

        $currentStats = $this->statsByPath($searchConsole->searchAnalytics($currentStart, $currentEnd, ['page']));
        $previousStats = $this->statsByPath($searchConsole->searchAnalytics($previousStart, $previousEnd, ['page']));
        $topQueries = $this->topQueriesByPath($searchConsole->searchAnalytics($currentStart, $currentEnd, ['page', 'query']));

        $articles = Article::query()
            ->readable()
            ->whereNotNull('category_id')
            ->with('category')
            ->orderByDesc('published_at')
            ->get();

        $articleLines = $articles
            ->map(function (Article $article) use ($searchConsole, $currentStats, $previousStats, $topQueries): string {
                $path = $this->path($article->frontendUrl());
                $publicUrl = rtrim(config('services.google_search_console.public_url'), '/') . $path;
                $indexStatus = $searchConsole->inspect($publicUrl);

                return implode("\n", [
                    "- ID {$article->id} : {$article->title}",
                    '  Meta description : ' . ($article->aiFixableText('meta_description') ?: '(vide)'),
                    "  URL : {$publicUrl}, publié le {$article->published_at->format('d/m/Y')}",
                    '  Indexation : ' . ($indexStatus['coverageState'] ?? 'inconnue') . ' (' . ($indexStatus['verdict'] ?? '?') . ')',
                    '  28 derniers jours : ' . $this->describeStats($currentStats->get($path)),
                    '  28 jours précédents : ' . $this->describeStats($previousStats->get($path)),
                    '  Requêtes principales : ' . ($topQueries->get($path) ?: 'aucune'),
                ]);
            })
            ->implode("\n\n");

        $period = "du {$currentStart->format('d/m/Y')} au {$currentEnd->format('d/m/Y')}";

        $analysis = (new SearchConsoleAnalystAgent())->withSchema($this->schema())->prompt(<<<PROMPT
            <periode>
            {$period}, comparé au {$previousStart->format('d/m/Y')} – {$previousEnd->format('d/m/Y')}.
            </periode>

            <articles>
            {$articleLines}
            </articles>
            PROMPT);

        $articlesWithSuggestions = $this->storeSuggestions($articles, (array) ($analysis->suggestions ?? []));

        Notification::route('discord', config('blog.discord_channel_id'))
            ->notify(new SearchConsoleReportReady($period, (string) $analysis->report, $articlesWithSuggestions));

        notice('[SearchConsoleReportJob] Rapport envoyé', [
            'articles' => $articles->count(),
            'articles_with_suggestions' => $articlesWithSuggestions->count(),
        ]);
    }

    private function schema(): ObjectSchema
    {
        return new ObjectSchema('analysis', 'Rapport Search Console et suggestions', [
            new StringSchema('report', 'Le rapport pour Discord'),
            new ArraySchema('suggestions', 'Les actions applicables, une par élément', new ObjectSchema('suggestion', 'Suggestion', [
                new NumberSchema('article_id', 'L\'ID de l\'article visé'),
                new StringSchema('problem', 'Le constat chiffré et l\'action, en une phrase, en citant la requête visée'),
                new EnumSchema(
                    'field',
                    'Le champ réécrit, ou "' . self::NO_FIX . '" quand l\'action passe par l\'éditeur IA',
                    [...self::REWRITABLE_FIELDS, self::NO_FIX],
                ),
                new StringSchema('after', 'La nouvelle valeur complète du champ ; vide avec "' . self::NO_FIX . '"'),
                new ArraySchema('choices', 'Avec "' . self::NO_FIX . '" : les actions sur le contenu, 2 au plus ; vide sinon', new ObjectSchema('choice', 'Action', [
                    new StringSchema('label', 'Libellé du bouton : 2 à 5 mots commençant par un verbe à l\'infinitif'),
                    new StringSchema('instruction', 'Consigne précise pour l\'éditeur IA : l\'élément visé, la requête et le résultat attendu'),
                ], ['label', 'instruction'])),
            ], ['article_id', 'problem', 'field', 'after', 'choices'])),
        ], ['report', 'suggestions']);
    }

    /**
     * Replaces each analyzed article's suggestions with this week's: those
     * left unapplied rely on figures that are now stale.
     *
     * @param  Collection<int, Article>  $articles
     * @param  array<int, mixed>  $suggestions
     * @return Collection<int, Article> the articles left with suggestions
     */
    private function storeSuggestions(Collection $articles, array $suggestions): Collection
    {
        $suggestionsByArticleId = collect($suggestions)
            ->map(fn (mixed $suggestion): array => (array) $suggestion)
            ->groupBy(fn (array $suggestion): int => (int) ($suggestion['article_id'] ?? 0));

        return $articles->filter(function (Article $article) use ($suggestionsByArticleId): bool {
            $articleSuggestions = $suggestionsByArticleId->get($article->id, collect())
                ->map(fn (array $suggestion): ?array => $this->cleanSuggestion($article, $suggestion))
                ->filter()
                ->take(self::MAX_SUGGESTIONS_PER_ARTICLE)
                ->values()
                ->all();

            if ($articleSuggestions === [] && ! isset($article->ai_review['seo_suggestions'])) {
                return false;
            }

            $article->update(['ai_review' => [
                ...($article->ai_review ?? []),
                'seo_suggestions' => $articleSuggestions,
                'seo_suggested_at' => now()->toIso8601String(),
            ]]);

            return $articleSuggestions !== [];
        })->values();
    }

    /**
     * In the AI review's issue format, so that its fixes apply as is (see
     * Article::applyAiFix()): a rewritten field starts from its stored value.
     *
     * @param  array<string, mixed>  $suggestion
     * @return ?array{id: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}
     */
    private function cleanSuggestion(Article $article, array $suggestion): ?array
    {
        $problem = trim((string) ($suggestion['problem'] ?? ''));

        if ($problem === '') {
            return null;
        }

        $field = $suggestion['field'] ?? null;
        $after = trim((string) ($suggestion['after'] ?? ''));
        $rewritesField = in_array($field, self::REWRITABLE_FIELDS, true) && $after !== '';

        $choices = collect($suggestion['choices'] ?? [])
            ->map(fn (mixed $choice): array => [
                'label' => Str::limit(trim((string) (((array) $choice)['label'] ?? '')), 40, '…'),
                'instruction' => trim((string) (((array) $choice)['instruction'] ?? '')),
            ])
            ->filter(fn (array $choice): bool => $choice['label'] !== '' && $choice['instruction'] !== '')
            ->values()
            ->all();

        if (! $rewritesField && $choices === []) {
            return null;
        }

        return [
            'id' => Str::lower(Str::random(12)),
            'problem' => $problem,
            'field' => $rewritesField ? $field : null,
            'before' => $rewritesField ? $article->aiFixableText($field) : '',
            'after' => $rewritesField ? $after : '',
            'choices' => $choices,
        ];
    }

    /**
     * @param  array<int, array{keys: array<int, string>, clicks: float, impressions: float, ctr: float, position: float}>  $rows
     * @return Collection<string, array{keys: array<int, string>, clicks: float, impressions: float, ctr: float, position: float}>
     */
    private function statsByPath(array $rows): Collection
    {
        return collect($rows)->keyBy(fn (array $row): string => $this->path($row['keys'][0]));
    }

    /**
     * @param  array<int, array{keys: array<int, string>, clicks: float, impressions: float, ctr: float, position: float}>  $rows
     * @return Collection<string, string>
     */
    private function topQueriesByPath(array $rows): Collection
    {
        return collect($rows)
            ->sortByDesc('impressions')
            ->groupBy(fn (array $row): string => $this->path($row['keys'][0]))
            ->map(fn (Collection $queries): string => $queries
                ->take(self::TOP_QUERIES_PER_ARTICLE)
                ->map(fn (array $row): string => sprintf(
                    '« %s » (%d clics, %d impr., pos. %.1f)',
                    $row['keys'][1],
                    $row['clicks'],
                    $row['impressions'],
                    $row['position'],
                ))
                ->implode(', '));
    }

    /**
     * @param  ?array{clicks: float, impressions: float, ctr: float, position: float}  $stats
     */
    private function describeStats(?array $stats): string
    {
        if (! $stats) {
            return 'aucune impression';
        }

        return sprintf(
            '%d clics, %d impressions, CTR %.1f %%, position moyenne %.1f',
            $stats['clicks'],
            $stats['impressions'],
            $stats['ctr'] * 100,
            $stats['position'],
        );
    }

    /**
     * Pages are matched by path: Search Console knows the live domain,
     * the local app its own.
     */
    private function path(string $url): string
    {
        return rtrim((string) parse_url($url, PHP_URL_PATH), '/') ?: '/';
    }
}
