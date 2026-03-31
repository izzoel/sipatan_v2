<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostDisasterSectorResource\Pages;
use App\Models\PostDisasterSector;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostDisasterSectorResource extends Resource
{
    protected static ?string $model = PostDisasterSector::class;

    protected static ?string $navigationGroup = 'Master Data Pasca Bencana';
    protected static ?string $label = 'Sektor';
    protected static ?string $pluralLabel = 'Sektor';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Sektor')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(150)
                            ->label('Nama Sektor')
                            ->placeholder('Contoh: Permukiman'),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Sektor'),

                Tables\Columns\TextColumn::make('subsectors_count')
                    ->counts('subsectors')
                    ->label('Jumlah Sub-Sektor')
                    ->badge()
                    ->color('success'),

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
                //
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
            'index' => Pages\ListPostDisasterSectors::route('/'),
            'create' => Pages\CreatePostDisasterSector::route('/create'),
            'view' => Pages\ViewPostDisasterSector::route('/{record}'),
            'edit' => Pages\EditPostDisasterSector::route('/{record}/edit'),
        ];
    }
}
