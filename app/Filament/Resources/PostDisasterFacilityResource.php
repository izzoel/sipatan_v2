<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostDisasterFacilityResource\Pages;
use App\Models\PostDisasterFacility;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostDisasterFacilityResource extends Resource
{
    protected static ?string $model = PostDisasterFacility::class;

    protected static ?string $navigationGroup = 'Master Data Pasca Bencana';
    protected static ?string $label = 'Sarana';
    protected static ?string $pluralLabel = 'Sarana';
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Sarana')
                    ->schema([
                        Forms\Components\Select::make('subsector_id')
                            ->relationship('subsector', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Sub-Sektor'),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(150)
                            ->label('Nama Sarana')
                            ->placeholder('Contoh: Rumah Tempat Tinggal'),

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

                Tables\Columns\TextColumn::make('subsector.sector.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->label('Sektor')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('subsector.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('warning')
                    ->label('Sub-Sektor'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Sarana'),

                Tables\Columns\TextColumn::make('infrastructures_count')
                    ->counts('infrastructures')
                    ->label('Jumlah Prasarana')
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
                Tables\Filters\SelectFilter::make('subsector_id')
                    ->relationship('subsector', 'name')
                    ->label('Sub-Sektor'),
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
            'index' => Pages\ListPostDisasterFacilities::route('/'),
            'create' => Pages\CreatePostDisasterFacility::route('/create'),
            'view' => Pages\ViewPostDisasterFacility::route('/{record}'),
            'edit' => Pages\EditPostDisasterFacility::route('/{record}/edit'),
        ];
    }
}
