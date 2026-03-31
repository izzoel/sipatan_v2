<?php

namespace App\Filament\Resources\DamageIndicatorResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Relation Manager untuk mengelola Sub-Indikator
 * pada halaman detail Damage Indicator
 */
class SubIndicatorsRelationManager extends RelationManager
{
    protected static string $relationship = 'subIndicators';

    protected static ?string $title = 'Sub-Indikator';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Sub-Indikator')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Kerusakan Lantai'),

                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->nullable()
                    ->maxLength(65535)
                    ->rows(3)
                    ->placeholder('Deskripsi detail sub-indikator')
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('default_weight')
                    ->label('Bobot Default')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%')
                    ->helperText('Bobot kerusakan dalam persentase (0-100%)')
                    ->visible(fn () => $this->getOwnerRecord()->measurement_type === 'kerusakan'),

                Forms\Components\Select::make('default_duration_unit')
                    ->label('Unit Durasi Default')
                    ->options([
                        'hari' => 'Hari',
                        'bulan' => 'Bulan',
                        'tahun' => 'Tahun',
                    ])
                    ->helperText('Unit durasi untuk perhitungan kerugian')
                    ->visible(fn () => $this->getOwnerRecord()->measurement_type === 'kerugian'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Sub-Indikator')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(30)
                    ->toggleable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('default_weight')
                    ->label('Bobot Default')
                    ->suffix('%')
                    ->sortable()
                    ->placeholder('-')
                    ->visible(fn () => $this->getOwnerRecord()->measurement_type === 'kerusakan'),

                Tables\Columns\BadgeColumn::make('default_duration_unit')
                    ->label('Unit Durasi Default')
                    ->colors([
                        'success' => 'hari',
                        'warning' => 'bulan',
                        'danger' => 'tahun',
                    ])
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->placeholder('-')
                    ->visible(fn () => $this->getOwnerRecord()->measurement_type === 'kerugian'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diupdate Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['indicator_id'] = $this->getOwnerRecord()->id;
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
