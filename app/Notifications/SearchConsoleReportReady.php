<?php

namespace App\Notifications;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use NotificationChannels\Discord\DiscordChannel;
use NotificationChannels\Discord\DiscordMessage;

/**
 * The weekly Search Console report, then a link to the edit page of each
 * article whose suggestions wait to be applied there.
 */
class SearchConsoleReportReady extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Discord's hard cap on embed description length.
     */
    private const DESCRIPTION_MAX_LENGTH = 4096;

    /**
     * Discord's hard cap on message content length.
     */
    private const CONTENT_MAX_LENGTH = 2000;

    /**
     * @param  Collection<int, Article>  $articlesWithSuggestions
     */
    public function __construct(
        public readonly string $period,
        public readonly string $report,
        public readonly Collection $articlesWithSuggestions,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [DiscordChannel::class];
    }

    public function toDiscord(object $notifiable): DiscordMessage
    {
        return DiscordMessage::create(Str::limit($this->content(), self::CONTENT_MAX_LENGTH - 1, '…'))
            ->embed([
                'title' => 'Ce qui mérite ton attention',
                'color' => 0x4285F4,
                'description' => Str::limit($this->report, self::DESCRIPTION_MAX_LENGTH - 1, '…'),
            ]);
    }

    private function content(): string
    {
        $heading = "📈 Suivi Search Console des articles, {$this->period}.";

        if ($this->articlesWithSuggestions->isEmpty()) {
            return $heading;
        }

        $links = $this->articlesWithSuggestions
            ->map(function (Article $article): string {
                $count = trans_choice(':count suggestion|:count suggestions', count($article->ai_review['seo_suggestions']));
                $editUrl = ArticleResource::getUrl('edit', ['record' => $article], panel: 'admin');

                return "- [{$article->title}](<{$editUrl}>) : {$count}";
            })
            ->implode("\n");

        return "{$heading}\n\n**À appliquer dans l'admin :**\n{$links}";
    }
}
