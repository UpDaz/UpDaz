<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;

use function Illuminate\Support\php_binary;

/**
 * Starts an Artisan command detached from the current HTTP request, for
 * slow AI calls that must not hold it open (Discord's 3-second response
 * window, PHP's execution time limit on shared hosting), and since
 * QUEUE_CONNECTION=sync rules out a plain dispatch. A process that is
 * merely started gets killed by Symfony's Process destructor as soon as
 * the request ends, hence nohup through the shell. PHP_BINARY can't be
 * used either, as it points to php-fpm rather than the CLI under FPM, and
 * the `php` found on the PATH may be another version than the site's
 * (e.g. a Herd site isolated to a newer PHP): `blog.php_binary` then
 * names the right CLI.
 */
class BackgroundArtisan
{
    /**
     * @param  array<int, string>  $arguments
     */
    public static function run(array $arguments): void
    {
        $command = collect([config('blog.php_binary') ?: php_binary(), 'artisan', ...$arguments])
            ->map(fn (string $argument): string => escapeshellarg($argument))
            ->implode(' ');

        $log = escapeshellarg(storage_path('logs/discord-background.log'));

        Process::path(base_path())->run("nohup {$command} >> {$log} 2>&1 &");
    }
}
