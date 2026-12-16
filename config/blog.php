<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Discord Editorial Channel
    |--------------------------------------------------------------------------
    |
    | The Discord channel ID where the editorial team is notified when the
    | AI agent has generated a new article draft ready for review.
    |
    */

    'discord_channel_id' => env('BLOG_DISCORD_CHANNEL_ID'),

    /*
    |--------------------------------------------------------------------------
    | Fetch Volume Cap
    |--------------------------------------------------------------------------
    |
    | Maximum number of new articles FetchArticlesJob will pull per source
    | on each run. Null means no limit. Useful locally to keep the volume
    | fed into the AI pipeline small (and within free-tier quotas).
    |
    */

    'max_articles_per_source' => filled(env('BLOG_MAX_ARTICLES_PER_SOURCE'))
        ? (int) env('BLOG_MAX_ARTICLES_PER_SOURCE')
        : null,

    /*
    |--------------------------------------------------------------------------
    | Topics Proposed Per Run
    |--------------------------------------------------------------------------
    |
    | AnalyzeAndGroupArticlesJob groups raw articles into one WeeklyDigest
    | per eligible theme, each proposed as a topic on Discord. Only the N
    | richest themes (most raw articles) are kept per run: the editor
    | picks the ones worth an interview, the others expire.
    |
    */

    'topics_per_run' => (int) env('BLOG_TOPICS_PER_RUN', 3),

    /*
    |--------------------------------------------------------------------------
    | Third-Party Image Weight Cap
    |--------------------------------------------------------------------------
    |
    | Source images are hotlinked into generated articles. Any image heavier
    | than this (in kilobytes), unreachable, or whose weight can't be read
    | from its headers is left out, see RemoteImageInspector.
    |
    */

    'max_image_kilobytes' => (int) env('BLOG_MAX_IMAGE_KILOBYTES', 500),

    /*
    |--------------------------------------------------------------------------
    | AI Review Threshold
    |--------------------------------------------------------------------------
    |
    | ReviewArticleDraftJob scores each generated draft out of 100. A draft
    | below this score, or with any blocking issue (e.g. a fact missing from
    | its sources), is revised once automatically before the editor sees it.
    |
    */

    'review_min_score' => (int) env('BLOG_REVIEW_MIN_SCORE', 80),

    /*
    |--------------------------------------------------------------------------
    | PHP CLI Binary
    |--------------------------------------------------------------------------
    |
    | The PHP CLI used to run Artisan commands in the background (AI steps
    | started from Discord or the admin panel). Null means the `php` found
    | on the PATH, which may not be the site's version, e.g. on a Herd site
    | isolated to another PHP version than Herd's default.
    |
    */

    'php_binary' => env('BLOG_PHP_BINARY'),

];
