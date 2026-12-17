<?php

namespace Tests\Feature\Services;

use App\Services\BackgroundArtisan;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

class BackgroundArtisanTest extends TestCase
{
    public function testRunsTheCommandWithTheConfiguredPhpBinary(): void
    {
        Process::fake();
        config(['blog.php_binary' => '/opt/herd/bin/php84']);

        BackgroundArtisan::run(['articles:review', '12']);

        Process::assertRan(fn ($process): bool => str_starts_with($process->command, "nohup '/opt/herd/bin/php84' 'artisan' 'articles:review' '12'"));
    }

    public function testFallsBackToThePhpFoundOnThePath(): void
    {
        Process::fake();
        config(['blog.php_binary' => null]);

        BackgroundArtisan::run(['articles:review', '12']);

        Process::assertRan(fn ($process): bool => str_contains($process->command, "'artisan' 'articles:review' '12'")
            && ! str_contains($process->command, 'php84'));
    }
}
