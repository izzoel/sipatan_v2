<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DamageIndicatorResource\Pages;
use App\Models\DamageIndicator;
use App\Models\PostDisasterSubsector;
use App\Models\PostDisasterFacility;
use App\Models\PostDisasterInfrastructure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Filament Resource untuk mengelola Damage Indicators
 *
 * Admin dapat membuat, mengedit, dan menghapus template indikator kerusakan
 * yang akan digunakan sebagai checklist oleh tim lapangan
 */
class DamageIndicatorResource extends Resource
{
    protected static ?string $model = DamageIndicator::class;

    protected static ?string $navigationGroup = 'Manajemen Bencana';
    protected static ?string $label = 'Indikator Kerusakan';
    protected static ?string $pluralLabel = 'Indikator Kerusakan';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Klasifikasi Indikator')
                    ->description('Pilih sektor, subsektor, fasilitas, dan infrastruktur untuk indikator ini')
                    ->schema([
                        Forms\Components\Select::make('sector_id')
                            ->relationship('sector', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('subsector_id', null);
                                $set('facility_id', null);
                                $set('infrastructure_id', null);
                            })
                            ->label('Sektor')
                            ->helperText('Pilih sektor terlebih dahulu'),

                        Forms\Components\Select::make('subsector_id')
                            ->options(function (callable $get) {
                                $sectorId = $get('sector_id');
                                if (!$sectorId) {
                                    return [];
                                }
                                return PostDisasterSubsector::where('sector_id', $sectorId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('facility_id', null);
                                $set('infrastructure_id', null);
                            })
                            ->label('Subsektor (Opsional)')
                            ->helperText('Pilih subsektor jika diperlukan'),

                        Forms\Components\Select::make('facility_id')
                            ->options(function (callable $get) {
                                $subsectorId = $get('subsector_id');
                                if (!$subsectorId) {
                                    return [];
                                }
                                return PostDisasterFacility::where('subsector_id', $subsectorId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('infrastructure_id', null);
                            })
                            ->label('Fasilitas / Sarana (Opsional)')
                            ->helperText('Pilih fasilitas jika diperlukan'),

                        Forms\Components\Select::make('infrastructure_id')
                            ->options(function (callable $get) {
                                $facilityId = $get('facility_id');
                                if (!$facilityId) {
                                    return [];
                                }
                                return PostDisasterInfrastructure::where('facility_id', $facilityId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->label('Infrastruktur / Prasarana (Opsional)')
                            ->helperText('Pilih infrastruktur jika diperlukan'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Detail Indikator')
                    ->description('Isi detail indikator kerusakan yang akan dicek oleh tim')
                    ->schema([
                        Forms\Components\TextInput::make('component')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Komponen')
                            ->helperText('Contoh: Pondasi, Dinding, Atap, dll.')
                            ->placeholder('Contoh: Pondasi'),

                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->maxLength(65535)
                            ->rows(3)
                            ->label('Deskripsi Indikator')
                            ->helperText('Jelaskan apa yang harus dicek pada komponen ini')
                            ->placeholder('Contoh: Kerusakan pada pondasi rumah akibat pergeseran tanah')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('measurement_type')
                            ->options([
                                'kerusakan' => 'Kerusakan',
                                'kerugian' => 'Kerugian',
                            ])
                            ->required()
                            ->live()
                            ->label('Tipe Pengukuran')
                            ->helperText('Pilih tipe: kerusakan (damage) atau kerugian (loss)'),

                        Forms\Components\Toggle::make('has_sub_indicators')
                            ->label('Memiliki Sub-Indikator')
                            ->default(false)
                            ->live()
                            ->helperText('Aktifkan jika indikator ini memiliki sub-indikator'),

                        Forms\Components\TextInput::make('weight')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->label('Bobot')
                            ->helperText('Bobot dalam persentase (0-100%)')
                            ->placeholder('Contoh: 30'),

                        Forms\Components\TextInput::make('unit')
                            ->maxLength(50)
                            ->label('Satuan (Opsional)')
                            ->helperText('Contoh: m2, unit, pcs, dll.')
                            ->placeholder('Contoh: m2'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Sub-Indikator')
                    ->description('Tambahkan sub-indikator untuk indikator ini')
                    ->schema([
                        Forms\Components\Repeater::make('subIndicators')
                            ->relationship('subIndicators')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->label('Nama Sub-Indikator')
                                    ->placeholder('Contoh: Retak Ringan, Retak Berat, Roboh'),

                                Forms\Components\Textarea::make('description')
                                    ->maxLength(65535)
                                    ->rows(2)
                                    ->label('Deskripsi')
                                    ->placeholder('Jelaskan detail dari sub-indikator ini')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('default_weight')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->suffix('%')
                                    ->label('Bobot Default')
                                    ->helperText('Bobot dalam persentase (0-100%)')
                                    ->placeholder('Contoh: 3.00'),

                                Forms\Components\Select::make('default_duration_unit')
                                    ->options([
                                        'hari' => 'Hari',
                                        'bulan' => 'Bulan',
                                        'tahun' => 'Tahun',
                                    ])
                                    ->label('Satuan Waktu Default (Opsional)')
                                    ->placeholder('Pilih satuan waktu')
                                    ->helperText('Untuk tipe kerugian'),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->cloneable()
                            ->reorderable()
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Sub-Indikator')
                            ->itemLabel(fn (array $state): ?string =>
                                isset($state['name'])
                                    ? $state['name']
                                    : 'Sub-Indikator Baru'
                            ),
                    ])
                    ->hidden(fn (callable $get) => !$get('has_sub_indicators'))
                    ->columnSpanFull(),

                Forms\Components\Section::make('Informasi Audit')
                    ->description('Data pembuat dan pengubah (otomatis terisi)')
                    ->schema([
                        Forms\Components\Placeholder::make('created_at')
                            ->label('Dibuat Pada')
                            ->content(fn ($record) => $record ? $record->created_at->format('d M Y, H:i') : '-'),

                        Forms\Components\Placeholder::make('updated_at')
                            ->label('Diupdate Pada')
                            ->content(fn ($record) => $record ? $record->updated_at->format('d M Y, H:i') : '-'),

                        Forms\Components\Placeholder::make('creator.name')
                            ->label('Dibuat Oleh')
                            ->content(fn ($record) => $record ? $record->creator->name ?? '-' : '-'),

                        Forms\Components\Placeholder::make('updater.name')
                            ->label('Diupdate Oleh')
                            ->content(fn ($record) => $record ? $record->updater->name ?? '-' : '-'),
                    ])
                    ->columns(2)
                    ->hidden(fn ($record) => $record === null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('component')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->label('Komponen'),

                Tables\Columns\TextColumn::make('sector.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->label('Sektor'),

                Tables\Columns\TextColumn::make('subsector.name')
                    ->searchable()
                    ->toggleable()
                    ->badge()
                    ->color('gray')
                    ->label('Subsektor')
                    ->placeholder('-'),

                Tables\Columns\BadgeColumn::make('measurement_type')
                    ->colors([
                        'danger' => 'kerusakan',
                        'warning' => 'kerugian',
                    ])
                    ->label('Tipe Pengukuran')
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                Tables\Columns\IconColumn::make('has_sub_indicators')
                    ->boolean()
                    ->label('Sub-Indikator')
                    ->sortable(),

                Tables\Columns\TextColumn::make('weight')
                    ->sortable()
                    ->suffix('%')
                    ->label('Bobot')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan')
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('facility.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Fasilitas')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('infrastructure.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Infrastruktur')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('description')
                    ->searchable()
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Deskripsi'),

                Tables\Columns\TextColumn::make('creator.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat Oleh')
                    ->placeholder('-'),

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
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('measurement_type')
                    ->options([
                        'kerusakan' => 'Kerusakan',
                        'kerugian' => 'Kerugian',
                    ])
                    ->label('Tipe Pengukuran'),

                Tables\Filters\SelectFilter::make('sector_id')
                    ->relationship('sector', 'name')
                    ->label('Sektor')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('subsector_id')
                    ->relationship('subsector', 'name')
                    ->label('Subsektor')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('has_sub_indicators')
                    ->label('Memiliki Sub-Indikator')
                    ->placeholder('Semua')
                    ->trueLabel('Ya')
                    ->falseLabel('Tidak'),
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
            // SubIndicatorsRelationManager dihapus karena sudah menggunakan Repeater di form
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDamageIndicators::route('/'),
            'create' => Pages\CreateDamageIndicator::route('/create'),
            'edit' => Pages\EditDamageIndicator::route('/{record}/edit'),
        ];
    }

    /**
     * Global search untuk mencari indikator
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['component', 'description', 'sector.name', 'subsector.name'];
    }

    /**
     * Modifikasi query untuk hanya menampilkan indikator yang aktif
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['sector', 'subsector', 'facility', 'infrastructure']);
    }
}
