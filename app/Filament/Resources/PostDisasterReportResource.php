<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostDisasterReportResource\Pages;
use App\Filament\Resources\PostDisasterReportResource\RelationManagers;
use App\Models\PostDisasterReport;
use App\Models\PostDisasterSubsector;
use App\Models\PostDisasterFacility;
use App\Models\PostDisasterInfrastructure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Illuminate\Database\Eloquent\Builder;

class PostDisasterReportResource extends Resource
{
    protected static ?string $model = PostDisasterReport::class;

    protected static ?string $navigationGroup = 'Manajemen Bencana';
    protected static ?string $label = 'Laporan Pasca Bencana';
    protected static ?string $pluralLabel = 'Laporan Pasca Bencana';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Laporan')
                    ->schema([
                        Forms\Components\TextInput::make('report_title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->label('Judul Laporan'),

                        Forms\Components\Select::make('disaster_report_id')
                            ->relationship('disasterReport', 'title')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $disasterReport = \App\Models\DisasterReport::find($state);
                                    if ($disasterReport && $disasterReport->disaster_category_id) {
                                        $set('disaster_category_id', $disasterReport->disaster_category_id);
                                    }
                                }
                            })
                            ->label('Laporan Bencana Awal (Opsional)')
                            ->helperText('Pilih laporan bencana untuk otomatis mengisi kategori bencana'),

                        Forms\Components\Select::make('disaster_category_id')
                            ->relationship('disasterCategory', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Kategori Bencana')
                            ->helperText('Otomatis terisi jika laporan bencana dipilih'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Sektor & Klasifikasi (Dropdown Berjenjang)')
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
                            ->label('Sektor'),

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
                            ->label('Subsektor'),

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
                            ->label('Fasilitas / Sarana'),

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
                            ->label('Infrastruktur / Prasarana'),
                    ])
                    ->columns(2)
                    ->description('Pilih sektor terlebih dahulu, kemudian subsektor, fasilitas, dan infrastruktur akan muncul'),

                Forms\Components\Section::make('Informasi Lokasi')
                    ->schema([
                        Forms\Components\Select::make('subdistrict_id')
                            ->relationship('subdistrict', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Reset village when subdistrict changes
                                $set('village_id', null);
                            })
                            ->label('Kecamatan')
                            ->helperText('Pilih kecamatan terlebih dahulu'),

                        Forms\Components\Select::make('village_id')
                            ->options(function (callable $get) {
                                $subdistrictId = $get('subdistrict_id');
                                if (!$subdistrictId) {
                                    return [];
                                }
                                return \App\Models\Village::where('subdistrict_id', $subdistrictId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->label('Desa/Kelurahan')
                            ->helperText('Desa/Kelurahan akan muncul setelah memilih kecamatan')
                            ->disabled(fn (callable $get) => !$get('subdistrict_id'))
                            ->placeholder(fn (callable $get) => $get('subdistrict_id') ? 'Pilih Desa/Kelurahan' : 'Pilih kecamatan terlebih dahulu'),

                        Forms\Components\TextInput::make('latitude')
                            ->maxLength(50)
                            ->label('Latitude'),

                        Forms\Components\TextInput::make('longitude')
                            ->maxLength(50)
                            ->label('Longitude'),
                    ])
                    ->columns(2)
                    ->description('Pilih kecamatan terlebih dahulu, kemudian pilih desa/kelurahan yang sesuai'),

                Forms\Components\Section::make('Informasi Pemilik')
                    ->schema([
                        Forms\Components\Select::make('authority')
                            ->options([
                                'pusat' => 'Pusat',
                                'provinsi' => 'Provinsi',
                                'kabupaten' => 'Kabupaten',
                                'masyarakat/swasta' => 'Masyarakat/Swasta',
                            ])
                            ->label('Tingkat Kewenangan'),

                        Forms\Components\TextInput::make('owner_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Pemilik'),

                        Forms\Components\TextInput::make('owner_nik')
                            ->maxLength(50)
                            ->label('NIK Pemilik'),

                        Forms\Components\TextInput::make('owner_kk')
                            ->maxLength(50)
                            ->label('Nomor KK Pemilik'),

                        Forms\Components\TextInput::make('officer_name')
                            ->maxLength(255)
                            ->label('Nama Petugas'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Penilaian Kerusakan')
                    ->schema([
                        Forms\Components\Select::make('damage_level')
                            ->options([
                                'ringan' => 'Ringan (Light)',
                                'sedang' => 'Sedang (Medium)',
                                'berat' => 'Berat (Severe)',
                            ])
                            ->required()
                            ->label('Tingkat Kerusakan'),

                        Forms\Components\TextInput::make('unit')
                            ->maxLength(50)
                            ->label('Satuan'),

                        Forms\Components\TextInput::make('average_size')
                            ->maxLength(100)
                            ->label('Ukuran Rata-rata')
                            ->helperText('Contoh: 100m², 5 unit'),

                        Forms\Components\TextInput::make('unit_price')
                            ->prefix('Rp')
                            ->label('Harga Per Satuan')
                            ->numeric()
                            ->inputMode('numeric')
                            ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                            ->stripCharacters(['.', ','])
                            ->dehydrateStateUsing(fn ($state) => (int) str_replace(['.', ','], '', $state ?? '0')),

                        Forms\Components\TextInput::make('estimated_content_value')
                            ->prefix('Rp')
                            ->label('Nilai Perolehan Aset')
                            ->numeric()
                            ->inputMode('numeric')
                            ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                            ->stripCharacters(['.', ','])
                            ->dehydrateStateUsing(fn ($state) => (int) str_replace(['.', ','], '', $state ?? '0')),

                        Forms\Components\TextInput::make('estimated_damage')
                            ->prefix('Rp')
                            ->label('Estimasi Biaya Kerusakan')
                            ->numeric()
                            ->inputMode('numeric')
                            ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                            ->stripCharacters(['.', ','])
                            ->dehydrateStateUsing(fn ($state) => (int) str_replace(['.', ','], '', $state ?? '0'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $estimatedDamage = (int) str_replace(['.', ','], '', $state ?? '0');
                                $estimatedLoss = (int) str_replace(['.', ','], '', $get('estimated_loss') ?? '0');
                                $total = $estimatedDamage + $estimatedLoss;
                                $set('total_estimated', $total);
                            }),

                        Forms\Components\TextInput::make('estimated_loss')
                            ->prefix('Rp')
                            ->label('Estimasi Kerugian')
                            ->numeric()
                            ->inputMode('numeric')
                            ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                            ->stripCharacters(['.', ','])
                            ->dehydrateStateUsing(fn ($state) => (int) str_replace(['.', ','], '', $state ?? '0'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $estimatedDamage = (int) str_replace(['.', ','], '', $get('estimated_damage') ?? '0');
                                $estimatedLoss = (int) str_replace(['.', ','], '', $state ?? '0');
                                $total = $estimatedDamage + $estimatedLoss;
                                $set('total_estimated', $total);
                            }),

                        Forms\Components\TextInput::make('total_estimated')
                            ->prefix('Rp')
                            ->label('Total Estimasi')
                            ->helperText('Otomatis dihitung: Kerusakan + Kerugian')
                            ->numeric()
                            ->inputMode('numeric')
                            ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                            ->stripCharacters(['.', ','])
                            ->dehydrateStateUsing(fn ($state) => (int) str_replace(['.', ','], '', $state ?? '0'))
                            ->readOnly()
                            ->dehydrated()
                            ->extraInputAttributes(['style' => 'background-color: #f3f4f6; font-weight: bold; color: #1f2937;']),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Catatan'),

                        Forms\Components\FileUpload::make('images')
                            ->multiple()
                            ->image()
                            ->directory('post-disaster-reports')
                            ->disk('public')
                            ->maxSize(5120)
                            ->label('Gambar Kerusakan')
                            ->helperText('Upload beberapa gambar kerusakan (maks 5MB per gambar). Pada mode edit, hanya upload gambar baru yang ingin ditambahkan.')
                            ->columnSpanFull()
                            ->afterStateHydrated(function ($component, $state, $operation) {
                                // Ensure state is array for view/edit operations
                                if (is_string($state)) {
                                    $state = json_decode($state, true) ?? [];
                                }

                                // For edit mode, clear existing files to avoid conflicts
                                if ($operation === 'edit') {
                                    $component->state(null);
                                } else {
                                    // For view mode, set the decoded array
                                    $component->state($state);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state)),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('report_title')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->label('Judul'),

                Tables\Columns\TextColumn::make('sector.name')
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->label('Sektor'),

                Tables\Columns\TextColumn::make('subsector.name')
                    ->searchable()
                    ->toggleable()
                    ->label('Subsektor'),

                Tables\Columns\TextColumn::make('subdistrict.name')
                    ->searchable()
                    ->label('Kecamatan'),

                Tables\Columns\TextColumn::make('owner_name')
                    ->searchable()
                    ->label('Pemilik'),

                Tables\Columns\BadgeColumn::make('damage_level')
                    ->colors([
                        'success' => 'ringan',
                        'warning' => 'sedang',
                        'danger' => 'berat',
                    ])
                    ->label('Tingkat Kerusakan')
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('total_estimated')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total Estimasi'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('sector_id')
                    ->relationship('sector', 'name')
                    ->label('Sektor'),

                Tables\Filters\SelectFilter::make('subsector_id')
                    ->relationship('subsector', 'name')
                    ->label('Subsektor'),

                Tables\Filters\SelectFilter::make('subdistrict_id')
                    ->relationship('subdistrict', 'name')
                    ->label('Kecamatan'),

                Tables\Filters\SelectFilter::make('damage_level')
                    ->options([
                        'ringan' => 'Ringan',
                        'sedang' => 'Sedang',
                        'berat' => 'Berat',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),

                    // Export Actions
                    Tables\Actions\Action::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->url(fn ($record) => route('post-disaster-reports.export.pdf', ['ids' => $record->id]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->url(fn ($record) => route('post-disaster-reports.export.excel', ['ids' => $record->id]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->url(fn ($record) => route('post-disaster-reports.export.word', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    // Bulk Export Actions
                    Tables\Actions\BulkAction::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('post-disaster-reports.export.pdf', ['ids' => $ids]);
                        }),

                    Tables\Actions\BulkAction::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('post-disaster-reports.export.excel', ['ids' => $ids]);
                        }),

                    Tables\Actions\BulkAction::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('post-disaster-reports.export.word', ['ids' => $ids]);
                        }),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_all_pdf')
                    ->label('Ekspor Semua ke PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(route('post-disaster-reports.export.pdf'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_all_excel')
                    ->label('Ekspor Semua ke Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->url(route('post-disaster-reports.export.excel'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_all_word')
                    ->label('Ekspor Semua ke Word')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->url(route('post-disaster-reports.export.word'))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // Assessments sudah dipindah ke PostDisasterAssessmentResource (Resource terpisah)
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPostDisasterReports::route('/'),
            'create' => Pages\CreatePostDisasterReport::route('/create'),
            'edit' => Pages\EditPostDisasterReport::route('/{record}/edit'),
            'view' => Pages\ViewPostDisasterReport::route('/{record}'),
        ];
    }
}
