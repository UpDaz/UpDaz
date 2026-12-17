<?php

namespace App\Console\Commands;

use App\Jobs\SearchConsoleReportJob;
use Illuminate\Console\Command;

class SearchConsoleReport extends Command
{
    protected $signature = 'blog:search-console-report';

    protected $description = 'Posts on Discord the AI analysis of the articles\' Search Console figures, right away (the scheduler queues it weekly).';

    public function handle(): int
    {
        $this->info('Lecture de Search Console et analyse IA...');

        SearchConsoleReportJob::dispatchSync();

        $this->comment('Rapport envoyé sur Discord.');

        return self::SUCCESS;
    }
}
