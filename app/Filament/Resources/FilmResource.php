<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FilmResource\Pages;
use App\Filament\Resources\FilmResource\RelationManagers;
use App\Models\Film;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FilmResource extends Resource
{
    protected static ?string $model = Film::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('original_title')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('synopsis')
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('year')
                                    ->numeric()
                                    ->minValue(1900)
                                    ->maxValue(now()->year + 10),
                                Forms\Components\TextInput::make('runtime_minutes')
                                    ->numeric()
                                    ->label('Runtime (minutes)'),
                                Forms\Components\TextInput::make('country')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('rating_cert')
                                    ->label('Rating/Certification')
                                    ->maxLength(50),
                            ]),
                    ]),
                Forms\Components\Section::make('Metadata')
                    ->schema([
                        Forms\Components\TagsInput::make('languages'),
                        Forms\Components\TagsInput::make('genres'),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('imdb_id')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('tmdb_id')
                                    ->maxLength(255),
                            ]),
                        Forms\Components\TextInput::make('trailer_url')
                            ->url()
                            ->maxLength(255),
                    ]),
                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'active' => 'Active',
                                'archived' => 'Archived',
                            ])
                            ->default('draft')
                            ->required(),
                        Forms\Components\DateTimePicker::make('published_at'),
                    ]),
                Forms\Components\FileUpload::make('poster_upload')
                    ->label('Poster')
                    ->image()
                    ->directory('films/posters')
                    ->visibility('public')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('poster')
                    ->getStateUsing(function (Film $record): ?string {
                        $media = $record->getFirstMediaUrl('poster');
                        return $media ?: null;
                    })
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder-poster.png')),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('runtime_minutes')
                    ->label('Runtime')
                    ->suffix(' min')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'active' => 'success',
                        'archived' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'active' => 'Active',
                        'archived' => 'Archived',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\VersionsRelationManager::class,
            RelationManagers\PeopleRelationManager::class,
            RelationManagers\LeadsRelationManager::class,
            RelationManagers\ContractsRelationManager::class,
            RelationManagers\RightsholdersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFilms::route('/'),
            'create' => Pages\CreateFilm::route('/create'),
            'view' => Pages\ViewFilm::route('/{record}'),
            'edit' => Pages\EditFilm::route('/{record}/edit'),
        ];
    }
}
