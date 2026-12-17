<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\Article;
use App\Models\Category;
use App\Services\CoverImage;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->disabled(fn (?Article $record): bool => (bool) $record?->isLockedByAiCorrection())
            ->components([
                AiReviewFieldset::make(),
                TextInput::make('title')
                    ->columnSpan(1)
                    ->autofocus()
                    ->live(true)
                    ->afterStateUpdated(
                        function (Get $get, Set $set, ?string $operation, ?string $old, ?string $state) {
                            if ($operation === 'create') {
                                $set('slug', Str::slug($state));
                            }
                        }
                    )
                    ->required(),
                TextInput::make('slug')
                    ->columnSpanFull()
                    ->columnSpan(1)
                    ->required(),
                TextInput::make('catch_phrase')
                    ->columnSpanFull()
                    ->required(),
                Select::make('category_id')
                    ->label('Catégorie principale')
                    ->helperText("Utilisée dans l'URL de l'article.")
                    ->columnSpan(1)
                    ->relationship(
                        name: 'category',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->whereNotIn('slug', Category::LABEL_SLUGS),
                    ),
                Select::make('categories')
                    ->label('Catégories')
                    ->helperText('La catégorie principale y est ajoutée automatiquement.')
                    ->columnSpan(1)
                    ->multiple()
                    ->preload()
                    ->relationship(name: 'categories', titleAttribute: 'name')
                    ->saveRelationshipsUsing(function (Article $record, array $state): void {
                        $record->categories()->sync(
                            collect($state)->push($record->category_id)->filter()->unique()->all()
                        );
                    }),
                DatePicker::make('published_at')
                    ->label('Date de publication')
                    ->columnSpan(1)
                    ->live()
                    ->required(),
                Toggle::make('is_published')
                    ->columnSpan(1)
                    ->label('Publier ?')
                    ->default(false)
                    ->onColor('success')
                    ->offColor('danger')
                    ->live()
                    ->inline(false),
                ObsoleteUrlTargetSelect::make()
                    ->columnSpanFull()
                    ->visible(fn (Get $get, ?Article $record): bool => self::isBeingTakenOffline($get, $record))
                    ->required(fn (Get $get, ?Article $record): bool => self::isBeingTakenOffline($get, $record)),
                FileUpload::make('cover_image')
                    ->label('Image de l\'article')
                    ->helperText('Affichée en haut de l\'article et partagée sur les réseaux, recadrée en 1200×630 et convertie en WebP. Le bouton « Générer une image » donne le prompt pour la générer.')
                    ->image()
                    ->disk('public')
                    ->directory('articles/covers')
                    ->visibility('public')
                    ->imageAspectRatio('40:21')
                    ->automaticallyCropImagesToAspectRatio()
                    ->automaticallyResizeImagesMode('cover')
                    ->automaticallyResizeImagesToWidth('1200')
                    ->automaticallyResizeImagesToHeight('630')
                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => CoverImage::store($file))
                    ->maxSize(4096),
                MarkdownEditor::make('content')
                    ->columnSpanFull()
                    ->fileAttachmentsAcceptedFileTypes(['image/png', 'image/jpeg']),
            ]);
    }

    private static function isBeingTakenOffline(Get $get, ?Article $record): bool
    {
        if (! $record?->can_be_read) {
            return false;
        }

        if (! $get('is_published')) {
            return true;
        }

        return Carbon::parse($get('published_at'))->isFuture();
    }
}
