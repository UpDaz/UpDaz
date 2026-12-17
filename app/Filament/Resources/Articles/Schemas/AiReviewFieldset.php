<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\Article;
use App\Services\BackgroundArtisan;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Text;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;

/**
 * The last AI review of the article (see ReviewArticleDraftJob): its
 * score, then one callout per issue, blocking ones first, with a button
 * for each correction the reviewer proposed.
 */
class AiReviewFieldset
{
    private const FIELD_LABELS = [
        'title' => 'Titre',
        'catch_phrase' => 'Accroche',
        'meta_description' => 'Meta description',
        'content' => 'Contenu',
    ];

    public static function make(): Fieldset
    {
        return Fieldset::make(fn (?Article $record): string => self::heading($record))
            ->columnSpanFull()
            ->visible(fn (?Article $record): bool => filled($record?->ai_review))
            ->schema(fn (?Article $record): array => $record?->ai_review ? [
                Callout::make('Correction IA en cours')
                    ->description(new HtmlString('La page est verrouillée et se rechargera seule à la fin de la correction.<span wire:poll.5s="reloadAfterAiCorrection"></span>'))
                    ->info()
                    ->visible($record->isLockedByAiCorrection())
                    ->columnSpanFull(),
                ...(isset($record->ai_review['score']) ? [
                    Text::make("{$record->ai_review['score']}/100")
                        ->badge()
                        ->color($record->ai_review['score'] >= config('blog.review_min_score') ? 'success' : 'danger'),
                ] : []),
                ...$record->aiReviewIssues()->map(fn (array $issue): Callout => self::issueCallout($issue))->all(),
                Callout::make('Aucun problème relevé')
                    ->success()
                    ->visible($record->aiReviewIssues()->isEmpty())
                    ->columnSpanFull(),
            ] : []);
    }

    /**
     * @param  array{id: ?string, severity: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}  $issue
     */
    private static function issueCallout(array $issue): Callout
    {
        return Callout::make($issue['problem'])
            ->key("ai-issue-{$issue['id']}")
            ->status(match ($issue['severity']) {
                'blocking_issues' => 'danger',
                'seo_suggestions' => 'info',
                default => 'warning',
            })
            ->description($issue['severity'] === 'seo_suggestions' ? 'Suggestion Search Console' : null)
            ->actions(self::issueActions($issue))
            ->columnSpanFull();
    }

    /**
     * "Corriger" when the reviewer proposed a text replacement, then one
     * button per action it proposed. Issues reviewed before ids existed
     * get none: they can't be told apart once the list changes.
     *
     * @param  array{id: ?string, severity: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}  $issue
     * @return array<int, Action>
     */
    private static function issueActions(array $issue): array
    {
        if ($issue['id'] === null) {
            return [];
        }

        return [
            ...($issue['field'] ? [self::fixAction($issue)] : []),
            ...collect($issue['choices'])
                ->map(fn (array $choice, int $index): Action => self::choiceAction($issue, $choice, $index))
                ->all(),
        ];
    }

    /**
     * The AI rewrites the content in a detached process (see BackgroundArtisan),
     * then notifies the admin in the panel.
     *
     * @param  array{id: ?string, severity: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}  $issue
     * @param  array{label: string, instruction: string}  $choice
     */
    private static function choiceAction(array $issue, array $choice, int $index): Action
    {
        return Action::make("applyAiChoice{$index}")
            ->label($choice['label'])
            ->button()
            ->color('gray')
            ->icon(Heroicon::OutlinedSparkles)
            ->requiresConfirmation()
            ->modalHeading($choice['label'])
            ->modalDescription("{$choice['instruction']} L'IA modifie le contenu en arrière-plan et la page reste verrouillée jusqu'à la fin : les modifications non enregistrées seront perdues.")
            ->modalSubmitActionLabel('Appliquer')
            ->disabled(fn (Article $record): bool => $record->isLockedByAiCorrection())
            ->action(function (Article $record) use ($issue, $index): void {
                $record->lockForAiCorrection();

                BackgroundArtisan::run(['articles:apply-ai-choice', (string) $record->id, $issue['id'], (string) $index, '--notify=' . auth()->id()]);

                Notification::make()
                    ->title('Correction lancée')
                    ->body('Tu recevras une notification quand elle sera appliquée.')
                    ->success()
                    ->send();
            });
    }

    /**
     * Saves the fix right away, then reloads only the corrected field in
     * the form: unsaved edits to that field are replaced by the fixed value.
     *
     * @param  array{id: ?string, severity: string, problem: string, field: ?string, before: string, after: string, choices: array<int, array{label: string, instruction: string}>}  $issue
     */
    private static function fixAction(array $issue): Action
    {
        return Action::make('fixAiIssue')
            ->label('Corriger')
            ->button()
            ->icon(Heroicon::OutlinedWrench)
            ->modalHeading('Correction : ' . self::FIELD_LABELS[$issue['field']])
            ->modalDescription($issue['problem'])
            ->modalWidth('3xl')
            ->fillForm([
                'before' => $issue['before'],
                'after' => $issue['after'],
            ])
            ->schema([
                Textarea::make('before')
                    ->label('Avant')
                    ->placeholder('(vide)')
                    ->disabled()
                    ->autosize(),
                Textarea::make('after')
                    ->label('Après')
                    ->required(Article::isAiWholeValueField($issue['field']))
                    ->helperText(Article::isAiWholeValueField($issue['field']) ? null : 'Laisse vide pour supprimer le passage.')
                    ->autosize(),
            ])
            ->modalSubmitActionLabel('Appliquer la correction')
            ->disabled(fn (Article $record): bool => $record->isLockedByAiCorrection())
            ->action(function (array $data, Article $record, EditRecord $livewire) use ($issue): void {
                if (! $record->applyAiFix($issue['id'], (string) ($data['after'] ?? ''))) {
                    Notification::make()
                        ->title('Correction impossible')
                        ->body('Le passage a changé depuis la relecture : relance la relecture IA ou corrige à la main.')
                        ->danger()
                        ->send();

                    return;
                }

                $livewire->refreshFormData([$issue['field']]);

                Notification::make()
                    ->title('Correction appliquée')
                    ->success()
                    ->send();
            });
    }

    /**
     * An article analyzed in Search Console but never reviewed has only
     * suggestions: no score nor review date.
     */
    private static function heading(?Article $record): string
    {
        if (! isset($record?->ai_review['reviewed_at'])) {
            return 'Suggestions IA';
        }

        $date = Carbon::parse($record->ai_review['reviewed_at'])->format('d/m/Y à H:i');

        return ($record->ai_review['auto_revised'] ?? false)
            ? "Relecture IA - Relu le {$date}, après une correction automatique"
            : "Relecture IA - Relu le {$date}";
    }
}
