<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostDisasterSubsectorResource\Pages;
use App\Models\PostDisasterSubsector;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostDisasterSubsectorResource extends Resource
{
    protected static ?string $model = PostDisasterSubsector::class;

    protected static ?string $navigationGroup = 'Master Data Pasca Bencana';
    protected static ?string $label = 'Sub-Sektor';
    protected static ?string $pluralLabel = 'Sub-Sektor';
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Sub-Sektor')
                    ->schema([
                        Forms\Components\Select::make('sector_id')
                            ->relationship('sector', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Sektor'),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(150)
                            ->label('Nama Sub-Sektor')
                            ->placeholder('Contoh: Rumah'),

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

                Tables\Columns\TextColumn::make('sector.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->label('Sektor'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Sub-Sektor'),

                Tables\Columns\TextColumn::make('facilities_count')
                    ->counts('facilities')
                    ->label('Jumlah Sarana')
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
                Tables\Filters\SelectFilter::make('sector_id')
                    ->relationship('sector', 'name')
                    ->label('Sektor'),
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
            'index' => Pages\ListPostDisasterSubsectors::route('/'),
            'create' => Pages\CreatePostDisasterSubsector::route('/create'),
            'view' => Pages\ViewPostDisasterSubsector::route('/{record}'),
            'edit' => Pages\EditPostDisasterSubsector::route('/{record}/edit'),
        ];
    }
}
