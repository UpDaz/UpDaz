<?php

namespace App\Filament\Resources\Articles\Actions;

use App\Models\Article;
use App\Services\BackgroundArtisan;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/**
 * Runs the AI reviewer in a detached process: with a sync queue, the AI
 * call would otherwise hold the admin request past PHP's time limit.
 */
class ReviewWithAiAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'reviewWithAi';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Lancer la relecture IA')
            ->icon(Heroicon::OutlinedSparkles)
            ->color('info')
            ->outlined()
            ->requiresConfirmation()
            ->modalDescription('L\'IA note l\'article et liste ses problèmes, sans modifier son contenu. Tu recevras une notification quand elle aura terminé, en général après une minute.')
            ->modalSubmitActionLabel('Lancer')
            ->disabled(fn (Article $record): bool => $record->isLockedByAiCorrection())
            ->action(function (Article $record): void {
                BackgroundArtisan::run(['articles:review', (string) $record->id, '--notify=' . auth()->id()]);

                Notification::make()
                    ->title('Relecture IA lancée')
                    ->body('Tu recevras une notification quand elle sera terminée.')
                    ->success()
                    ->send();
            });
    }
}
