<?php

namespace App\Models;

use App\Casts\Markdown as CastMarkdown;
use App\Services\CoverImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    /**
     * How long a signed preview link stays valid (see `frontendUrl()`).
     */
    public const PREVIEW_LINK_VALIDITY_DAYS = 30;

    /**
     * Fields an AI review fix can rewrite (see ReviewArticleDraftJob). The
     * slug is left out: changing it would move a published article's URL.
     */
    public const AI_FIXABLE_FIELDS = ['title', 'catch_phrase', 'meta_description', 'content'];

    /**
     * Where `ai_review` keeps its issues: the AI reviewer's blocking issues
     * and improvements, then the Search Console suggestions (see
     * SearchConsoleReportJob), which outlive a new review.
     */
    public const AI_REVIEW_SEVERITIES = ['blocking_issues', 'improvements', 'seo_suggestions'];

    protected $fillable = [
        'title',
        'content',
        'is_published',
        'catch_phrase',
        'slug',
        'category_id',
        'published_at',
        'meta_description',
        'tags',
        'generated_by_agent',
        'ai_review',
        'cover_image',
        'image_prompt',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'content' => CastMarkdown::class,
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'content_updated_at' => 'datetime',
        'tags' => 'array',
        'generated_by_agent' => 'boolean',
        'ai_review' => 'array',
    ];

    /**
     * The main category: it builds the article's canonical URL.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Every category the article is listed in, main category included.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /** @return Collection<int, Category> */
    public function categoriesWithMainFirst(): Collection
    {
        return $this->categories
            ->sortBy(fn (Category $category): int => $category->id === $this->category_id ? 0 : 1)
            ->values();
    }

    /**
     * Same rule as `can_be_read`, as a query: published and already due.
     */
    public function scopeReadable(Builder $query): void
    {
        $query->where('is_published', true)
            ->where('published_at', '<=', Carbon::now());
    }

    public function getCanBeReadAttribute()
    {
        return $this->is_published && $this->published_at->lte(Carbon::now());
    }

    public function getMetaTitleAttribute(): string
    {
        return Str::limit($this->title, 52, '…', preserveWords: true);
    }

    public function getMetaDescriptionAttribute()
    {
        return $this->attributes['meta_description'] ?? Str::limit((string) $this->catch_phrase, 155, '…', preserveWords: true);
    }

    /**
     * The relative public URL (`/articles/{category}/{slug}`), built from
     * the attributes as they were loaded when `$original` is true: the
     * observer needs the URL an article had before being saved.
     */
    public function publicPath(bool $original = false): ?string
    {
        $categoryId = $original ? $this->getOriginal('category_id') : $this->category_id;
        $slug = $original ? $this->getOriginal('slug') : $this->slug;

        if ($categoryId === null) {
            return null;
        }

        $category = Category::query()->find($categoryId);

        if (! $category) {
            return null;
        }

        return route('article', ['categorySlug' => $category->slug, 'slug' => $slug], false);
    }

    /**
     * Where the editor opens Gemini to draw the cover by hand: image
     * generation is not free through the API.
     */
    public const NANO_BANANA_URL = 'https://gemini.google.com/image';

    /**
     * The cover uploaded in the admin, shown atop the article and shared
     * as its og:image; null when it has none.
     */
    public function coverUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        return Storage::disk('public')->url($this->cover_image);
    }

    /**
     * The WebP twin of the cover, stored next to it (see CoverImage).
     */
    public function coverWebpUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        return Storage::disk('public')->url(CoverImage::webpPath($this->cover_image));
    }

    /**
     * The prompt to paste in Gemini: the scene the writer described, or the
     * title and catch phrase for articles written before it did. The
     * look itself comes from the editor's saved Gemini style.
     */
    public function nanoBananaPrompt(): string
    {
        $scene = filled($this->image_prompt)
            ? $this->image_prompt
            : "Une métaphore visuelle du sujet de l'article « {$this->title} » : {$this->catch_phrase}";

        return "@editorial_tech_minimaliste {$scene} Format paysage 1200×630. Aucun texte, aucune lettre, aucun logo.";
    }

    /**
     * Published articles the AI writer may link to, and the reviewer accept
     * links to, one per line: URL, title and catch phrase.
     *
     * @param  array<int, ?int>  $excludedIds  the article being written or updated
     */
    public static function internalLinksBrief(array $excludedIds = []): string
    {
        // ponytail: newest 60 only, to bound the prompt; pick by topic if the blog outgrows it
        return self::query()
            ->readable()
            ->whereNotNull('category_id')
            ->whereNotIn('id', array_filter($excludedIds))
            ->with('category')
            ->latest('published_at')
            ->limit(60)
            ->get()
            ->map(fn (self $article): string => "- {$article->frontendUrl()} : {$article->title}. {$article->catch_phrase}")
            ->implode("\n") ?: 'Aucun article publié.';
    }

    /**
     * What readers see changing, unlike updated_at, which an AI review or
     * a category change also moves.
     */
    public const PUBLIC_CONTENT_FIELDS = ['title', 'catch_phrase', 'content'];

    /**
     * The date given to readers and search engines as the last update.
     */
    public function lastModifiedAt(): ?Carbon
    {
        if ($this->content_updated_at === null) {
            return $this->published_at;
        }

        return $this->content_updated_at->max($this->published_at);
    }

    /**
     * Updated on a later day than its publication: worth showing.
     */
    public function wasUpdatedAfterPublication(): bool
    {
        if ($this->content_updated_at === null) {
            return false;
        }

        return $this->content_updated_at->isAfter($this->published_at->copy()->endOfDay());
    }

    public function wasReadable(): bool
    {
        $publishedAt = $this->getOriginal('published_at');

        return (bool) $this->getOriginal('is_published')
            && $publishedAt !== null
            && $publishedAt->lte(Carbon::now());
    }

    /**
     * Where this article can be read on the front-office: its normal
     * public URL once published and categorized, or a signed preview
     * link otherwise (dedicated, non-public access — see
     * `ArticlesController::preview()`).
     */
    public function frontendUrl(): string
    {
        if ($this->can_be_read && $this->category_id !== null) {
            return route('article', [
                'categorySlug' => $this->category->slug,
                'slug' => $this->slug,
            ]);
        }

        return URL::temporarySignedRoute(
            'articles.preview',
            now()->addDays(self::PREVIEW_LINK_VALIDITY_DAYS),
            ['article' => $this->id],
        );
    }

    /**
     * The issues of the last AI review, blocking ones first. Reviews stored
     * before fixes existed hold plain strings, and those before issue ids
     * have none: they read as issues without any action.
     *
     * @return SupportCollection<int, array{id: ?string, severity: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}>
     */
    public function aiReviewIssues(): SupportCollection
    {
        return collect(self::AI_REVIEW_SEVERITIES)
            ->flatMap(fn (string $severity): array => collect($this->ai_review[$severity] ?? [])
                ->map(fn (array|string $issue): array => is_string($issue) ? ['problem' => $issue] : $issue)
                ->map(fn (array $issue): array => [
                    'id' => $issue['id'] ?? null,
                    'severity' => $severity,
                    'problem' => $issue['problem'],
                    'field' => $issue['field'] ?? null,
                    'before' => $issue['before'] ?? '',
                    'after' => $issue['after'] ?? '',
                    'choices' => $issue['choices'] ?? [],
                ])
                ->all())
            ->values();
    }

    /**
     * An AI correction runs in a detached process (see ApplyAiReviewChoice):
     * the edit page stays locked meanwhile. The lock expires on its own if
     * that process dies before releasing it.
     */
    public function lockForAiCorrection(): void
    {
        Cache::put("article:{$this->id}:ai-correction", true, now()->addMinutes(10));
    }

    public function unlockAiCorrection(): void
    {
        Cache::forget("article:{$this->id}:ai-correction");
    }

    public function isLockedByAiCorrection(): bool
    {
        return Cache::has("article:{$this->id}:ai-correction");
    }

    /**
     * @return ?array{id: ?string, severity: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}
     */
    public function aiReviewIssue(string $id): ?array
    {
        return $this->aiReviewIssues()->firstWhere('id', $id);
    }

    /**
     * The `ai_review` value once the given issue is solved.
     *
     * @return array<string, mixed>
     */
    public function aiReviewWithout(string $issueId): array
    {
        $review = $this->ai_review;

        foreach (self::AI_REVIEW_SEVERITIES as $severity) {
            $review[$severity] = collect($review[$severity] ?? [])
                ->reject(fn (array|string $issue): bool => is_array($issue) && ($issue['id'] ?? null) === $issueId)
                ->values()
                ->all();
        }

        return $review;
    }

    /**
     * Short fields are fixed by rewriting their whole value; the content,
     * by replacing one passage of it.
     */
    public static function isAiWholeValueField(string $field): bool
    {
        return $field !== 'content';
    }

    /**
     * The stored value an AI fix applies to: raw Markdown for the content.
     */
    public function aiFixableText(string $field): string
    {
        return (string) ($this->getAttributes()[$field] ?? '');
    }

    /**
     * Applies an AI review fix with `$after` as its new text, then drops the
     * issue. Refused when the field changed since the review: a short field
     * no longer holds the reviewed value, or the content no longer holds the
     * passage exactly once.
     */
    public function applyAiFix(string $issueId, string $after): bool
    {
        $issue = $this->aiReviewIssue($issueId);

        if (! in_array($issue['field'] ?? null, self::AI_FIXABLE_FIELDS, true)) {
            return false;
        }

        $fixedText = $this->aiFixedText($issue['field'], $issue['before'], $after);

        if ($fixedText === null) {
            return false;
        }

        $this->update([
            $issue['field'] => $fixedText,
            'ai_review' => $this->aiReviewWithout($issueId),
        ]);

        return true;
    }

    private function aiFixedText(string $field, string $before, string $after): ?string
    {
        $currentText = $this->aiFixableText($field);

        if (self::isAiWholeValueField($field)) {
            return $currentText === $before ? $after : null;
        }

        if ($before === '') {
            return null;
        }

        if (substr_count($currentText, $before) !== 1) {
            return null;
        }

        return Str::replaceFirst($before, $after, $currentText);
    }
}
