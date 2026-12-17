<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Filament\Resources\Articles\Actions\ReviewWithAiAction;
use App\Filament\Resources\Articles\Schemas\ObsoleteUrlTargetSelect;
use App\Models\Article;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('category'))
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                TextColumn::make('published_at')
                    ->label('Date de publication')
                    ->dateTime('d/m/Y')
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->badge()
                    ->placeholder('—'),
                IconColumn::make('has_cover')
                    ->label('Image')
                    ->state(fn (Article $record): bool => filled($record->cover_image))
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Publié')
                    ->icon(fn (int $state): Heroicon => match ($state) {
                        0 => Heroicon::OutlinedXCircle,
                        1 => Heroicon::OutlinedCheckCircle,
                    })
                    ->color(fn (int $state): string => match ($state) {
                        0 => 'danger',
                        1 => 'success',
                    }),
                TextColumn::make('ai_review.score')
                    ->label('Note IA')
                    ->suffix('/100')
                    ->badge()
                    ->color(fn (int $state): string => $state >= config('blog.review_min_score') ? 'success' : 'danger')
                    ->placeholder('—'),
                TextColumn::make('ai_review.reviewed_at')
                    ->label('Dernière relecture IA')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Catégorie')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('cover_image')
                    ->label('Image')
                    ->nullable()
                    ->trueLabel('Avec image')
                    ->falseLabel('Sans image'),
                TernaryFilter::make('is_published')
                    ->label('Publié'),
                SelectFilter::make('ai_review_score')
                    ->label('Note IA')
                    ->options([
                        'passed' => 'Au-dessus du seuil',
                        'failed' => 'Sous le seuil',
                        'unreviewed' => 'Pas encore relu',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'passed' => $query->where('ai_review->score', '>=', config('blog.review_min_score')),
                        'failed' => $query->where('ai_review->score', '<', config('blog.review_min_score')),
                        'unreviewed' => $query->whereNull('ai_review->score'),
                        default => $query,
                    }),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns(['md' => 2, 'xl' => 4])
            ->deferFilters(false)
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    Action::make('Voir en ligne')
                        ->icon('heroicon-o-eye')
                        ->url(fn (Article $article): string => $article->frontendUrl())
                        ->openUrlInNewTab(),
                    ReviewWithAiAction::make(),
                    ObsoleteUrlTargetSelect::configureDeleteAction(DeleteAction::make()),
                ]),
            ]);
    }
}
