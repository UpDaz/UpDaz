<?php

namespace App\Models;

use Database\Factories\RawArticleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class RawArticle extends Model
{
    /** @use HasFactory<RawArticleFactory> */
    use HasFactory;

    protected $fillable = [
        'source_id',
        'title',
        'url',
        'content',
        'image_url',
        'published_at',
        'theme',
        'summary',
        'keywords',
        'analyzed_at',
        'digested_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'keywords' => 'array',
            'analyzed_at' => 'datetime',
            'digested_at' => 'datetime',
        ];
    }

    /**
     * The scraped text given to the AI writer and reviewer, cut so that a
     * long page does not crowd out the other sources.
     */
    public function promptText(): string
    {
        return Str::limit(trim((string) $this->content), 6000);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }
}
