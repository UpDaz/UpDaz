<?php

namespace App\Console\Commands;

use App\Filament\Resources\Articles\ArticleResource;
use App\Jobs\ApplyAiReviewChoiceJob;
use App\Models\Article;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;
use Throwable;

class ApplyAiReviewChoice extends Command
{
    protected $signature = 'articles:apply-ai-choice
        {article}
        {issue : ID of the issue in the article\'s AI review}
        {choice : Position of the chosen action among the issue\'s choices}
        {--notify= : ID of the admin user to notify in the panel once done}';

    protected $description = 'Applies one of the actions the AI reviewer proposed for an issue: started from the admin panel.';

    public function handle(): int
    {
        $article = Article::find($this->argument('article'));

        if (! $article) {
            $this->error("Article #{$this->argument('article')} introuvable.");

            return self::FAILURE;
        }

        $label = $article->aiReviewIssue($this->argument('issue'))['choices'][(int) $this->argument('choice')]['label'] ?? 'Correction';

        $this->info("Article #{$article->id} : « {$label} »...");

        try {
            (new ApplyAiReviewChoiceJob($article, $this->argument('issue'), (int) $this->argument('choice')))->handle();
        } catch (Throwable $e) {
            warning('[ApplyAiReviewChoice] Échec de la correction', [
                'article_id' => $article->id,
                'issue_id' => $this->argument('issue'),
                'error' => $e->getMessage(),
            ]);

            $article->unlockAiCorrection();
            $this->notifyAdmin($article, "« {$label} » a échoué", $e->getMessage(), 'danger');
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $article->unlockAiCorrection();

        $this->notifyAdmin($article, "« {$label} » appliqué", "Le contenu de « {$article->title} » a été modifié. Relance la relecture IA pour mettre la note à jour.", 'success');
        $this->comment('Correction appliquée.');

        return self::SUCCESS;
    }

    private function notifyAdmin(Article $article, string $title, string $body, string $status): void
    {
        $admin = User::find($this->option('notify'));

        if (! $admin) {
            return;
        }

        Notification::make()
            ->title($title)
            ->body($body)
            ->status($status)
            ->actions([
                Action::make('open')
                    ->label('Voir l\'article')
                    ->url(ArticleResource::getUrl('edit', ['record' => $article], panel: 'admin'))
                    ->markAsRead(),
            ])
            ->sendToDatabase($admin);
    }
}
