<?php

namespace App\Console;

use App\Jobs\SearchConsoleReportJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('sitemap:generate')->daily();
        $schedule->command('blog:generate-pipeline')->weeklyOn(Schedule::MONDAY, '08:00');
        $schedule->command('blog:expire-topics')->dailyAt('09:00');
        $schedule->job(new SearchConsoleReportJob(), 'ai-pipeline')->weeklyOn(Schedule::MONDAY, '07:30');
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
