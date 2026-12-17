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
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('categories'))
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Titre'),
                TextColumn::make('published_at')
                    ->label('Date de publication')
                    ->dateTime('d/m/Y')
                    ->sortable(),
                TextColumn::make('categories.name')
                    ->label('Catégories')
                    ->badge(),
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
                //
            ])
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
