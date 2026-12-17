<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

/**
 * Third-party images (mostly source featured images the pipeline used to
 * hotlink) come without reuse rights nor alt text: articles now get their
 * own cover image instead.
 */
class RemoveSourceImages extends Command
{
    /**
     * HTML `<img>` tags and Markdown images with an absolute URL, each
     * followed by the blank lines that came with it.
     */
    private const IMAGE_PATTERN = '/(?:<img\s[^>]*src="(?<html>https?:\/\/[^"]+)"[^>]*>|!\[[^\]]*\]\((?<markdown>https?:\/\/[^)\s]+)[^)]*\))\n*/i';

    protected $signature = 'articles:remove-source-images {--dry-run : Liste les images retirées sans modifier les articles}';

    protected $description = 'Removes images hosted on other sites from every article content.';

    public function handle(): int
    {
        $ownHost = parse_url(config('app.url'), PHP_URL_HOST);
        $removedCount = 0;

        Article::query()->orderBy('id')->each(function (Article $article) use ($ownHost, &$removedCount): void {
            $content = (string) $article->getRawOriginal('content');

            $cleanedContent = preg_replace_callback(self::IMAGE_PATTERN, function (array $matches) use ($ownHost, $article, &$removedCount): string {
                $url = ($matches['html'] ?? '') !== '' ? $matches['html'] : $matches['markdown'];

                if (parse_url($url, PHP_URL_HOST) === $ownHost) {
                    return $matches[0];
                }

                $this->line("Article #{$article->id} ({$article->slug}) : image retirée {$url}");
                $removedCount++;

                return '';
            }, $content);

            if ($cleanedContent === $content || $this->option('dry-run')) {
                return;
            }

            // Quietly: dropping images is not an update readers should see dated.
            $article->updateQuietly(['content' => $cleanedContent]);
        });

        $this->comment($this->option('dry-run')
            ? "{$removedCount} image(s) seraient retirées (simulation, aucun article modifié)."
            : "{$removedCount} image(s) retirées.");

        return self::SUCCESS;
    }
}
