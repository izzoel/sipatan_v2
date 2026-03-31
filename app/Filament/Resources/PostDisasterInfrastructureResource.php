<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostDisasterInfrastructureResource\Pages;
use App\Models\PostDisasterInfrastructure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostDisasterInfrastructureResource extends Resource
{
    protected static ?string $model = PostDisasterInfrastructure::class;

    protected static ?string $navigationGroup = 'Master Data Pasca Bencana';
    protected static ?string $label = 'Prasarana';
    protected static ?string $pluralLabel = 'Prasarana';
    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Prasarana')
                    ->schema([
                        Forms\Components\Select::make('facility_id')
                            ->relationship('facility', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Sarana'),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(150)
                            ->label('Nama Prasarana')
                            ->placeholder('Contoh: Pondasi'),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('facility.subsector.sector.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->label('Sektor')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('facility.subsector.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('warning')
                    ->label('Sub-Sektor')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('facility.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->label('Sarana'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Prasarana'),

                Tables\Columns\TextColumn::make('description')
                    ->limit(50)
                    ->label('Deskripsi')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat Pada'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Diupdate Pada'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('facility_id')
                    ->relationship('facility', 'name')
                    ->label('Sarana'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPostDisasterInfrastructures::route('/'),
            'create' => Pages\CreatePostDisasterInfrastructure::route('/create'),
            'view' => Pages\ViewPostDisasterInfrastructure::route('/{record}'),
            'edit' => Pages\EditPostDisasterInfrastructure::route('/{record}/edit'),
        ];
    }
}
