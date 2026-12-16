<?php

namespace App\Console\Commands;

use App\Filament\Resources\Articles\ArticleResource;
use App\Jobs\ReviewArticleDraftJob;
use App\Models\Article;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class ReviewArticle extends Command
{
    protected $signature = 'articles:review {article} {--notify= : ID of the admin user to notify in the panel once done}';

    protected $description = 'Scores an article with the AI reviewer, without changing its content nor notifying Discord: started from the admin panel.';

    public function handle(): int
    {
        $article = Article::find($this->argument('article'));

        if (! $article) {
            $this->error("Article #{$this->argument('article')} introuvable.");

            return self::FAILURE;
        }

        $this->info("Relecture IA de l'article #{$article->id}...");

        (new ReviewArticleDraftJob($article, allowsAutomaticRevision: false, notifiesEditor: false))->handle();

        $this->notifyAdmin($article);

        if (! $article->ai_review) {
            $this->error('La relecture IA a échoué, voir les logs.');

            return self::FAILURE;
        }

        $this->comment("Note : {$article->ai_review['score']}/100.");

        return self::SUCCESS;
    }

    private function notifyAdmin(Article $article): void
    {
        $admin = User::find($this->option('notify'));

        if (! $admin) {
            return;
        }

        $notification = Notification::make()
            ->actions([
                Action::make('open')
                    ->label('Voir l\'article')
                    ->url(ArticleResource::getUrl('edit', ['record' => $article], panel: 'admin'))
                    ->markAsRead(),
            ]);

        if (! $article->ai_review) {
            $notification
                ->title('La relecture IA a échoué')
                ->body("« {$article->title} » n'a pas pu être relu, voir les logs.")
                ->danger()
                ->sendToDatabase($admin);

            return;
        }

        $isAboveThreshold = $article->ai_review['score'] >= config('blog.review_min_score');

        $notification
            ->title("Relecture IA terminée : {$article->ai_review['score']}/100")
            ->body("« {$article->title} » : {$this->issuesSummary($article->ai_review)}.")
            ->status($isAboveThreshold ? 'success' : 'warning')
            ->sendToDatabase($admin);
    }

    /**
     * @param  array{blocking_issues: array<int, string>, improvements: array<int, string>}  $review
     */
    private function issuesSummary(array $review): string
    {
        $blockingCount = count($review['blocking_issues']);
        $improvementCount = count($review['improvements']);

        if ($blockingCount + $improvementCount === 0) {
            return 'aucun problème relevé';
        }

        return trans_choice(':count bloquant|:count bloquants', $blockingCount)
            . ', '
            . trans_choice(':count amélioration|:count améliorations', $improvementCount);
    }
}
