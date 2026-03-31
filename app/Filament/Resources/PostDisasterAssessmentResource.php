<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostDisasterAssessmentResource\Pages;
use App\Models\PostDisasterAssessment;
use App\Models\PostDisasterReport;
use App\Models\DamageIndicator;
use App\Models\DamageSubIndicator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Resource untuk Hasil Penilaian (Post Disaster Assessment)
 *
 * Workflow:
 * 1. Admin/Tim membuat Laporan Pasca Bencana terlebih dahulu
 * 2. Memastikan indikator kerusakan/kerugian sudah dimasukkan
 * 3. Membuat Hasil Penilaian yang terhubung dengan Laporan Pasca Bencana
 * 4. Pilih indikator → Sub-indicator muncul sebagai checkbox list
 * 5. Checklist sub-indicator yang sesuai kondisi lapangan
 */
class PostDisasterAssessmentResource extends Resource
{
    protected static ?string $model = PostDisasterReport::class;

    protected static ?string $navigationGroup = 'Manajemen Bencana';
    protected static ?string $label = 'Hasil Penilaian';
    protected static ?string $pluralLabel = 'Hasil Penilaian';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Laporan')
                    ->description('Pilih laporan pasca bencana yang akan dinilai')
                    ->schema([
                        Forms\Components\Select::make('id')
                            ->label('Laporan Pasca Bencana')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live(onBlur: true)
                            ->options(function ($record) {
                                // $record null = Create mode
                                // $record exists = Edit mode
                                if ($record === null) {
                                    // Create: Hanya tampilkan laporan yang belum pernah dibuat assessment
                                    return PostDisasterReport::whereDoesntHave('assessments')
                                        ->with('sector')
                                        ->get()
                                        ->mapWithKeys(function ($report) {
                                            $sectorName = $report->sector?->name ?? 'Sektor';
                                            return [$report->id => "{$report->report_title} ({$sectorName})"];
                                        });
                                } else {
                                    // Edit: Tampilkan semua laporan
                                    return PostDisasterReport::with('sector')
                                        ->get()
                                        ->mapWithKeys(function ($report) {
                                            $sectorName = $report->sector?->name ?? 'Sektor';
                                            return [$report->id => "{$report->report_title} ({$sectorName})"];
                                        });
                                }
                            })
                            ->helperText(fn ($record) => $record === null
                                ? 'Hanya laporan yang belum dinilai yang akan muncul'
                                : 'Semua laporan ditampilkan saat edit')
                            ->columnSpanFull()
                            ->disabled(fn (string $operation) => $operation === 'edit')
                            ->afterStateHydrated(function (Forms\Set $set, $state, $record) {
                                if ($record) {
                                    $set('id', $record->id);
                                }
                            }),
                    ]),

                Forms\Components\Section::make('Daftar Penilaian Indikator')
                    ->description('Tambahkan satu atau lebih indikator untuk dinilai')
                    ->schema([
                        Forms\Components\Repeater::make('assessments')
                            ->label('Indikator Penilaian')
                            ->relationship('assessments')
                            ->schema([
                                Forms\Components\Select::make('indicator_id')
                                    ->label('Indikator')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live(onBlur: true)
                                    ->options(function (callable $get) {
                                        $reportId = $get('../../id');
                                        if (!$reportId) return [];

                                        $report = PostDisasterReport::find($reportId);
                                        if (!$report) return [];

                                        return DamageIndicator::with('sector')
                                            ->where('sector_id', $report->sector_id)
                                            ->get()
                                            ->mapWithKeys(function ($indicator) {
                                                $sectorName = $indicator->sector?->name ?? 'Sektor';
                                                $label = $sectorName . ' > ' . $indicator->component . ' (' . ucfirst($indicator->measurement_type) . ')';
                                                return [$indicator->id => $label];
                                            });
                                    })
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        $set('sub_indicator_ids', []);
                                        $set('measurement_type', null);
                                        $set('component_count', 1);
                                        $set('damage_weight', null);
                                        $set('damage_multiplier', 1000);
                                        $set('quantity', 1);
                                        $set('unit_price', null);
                                        $set('duration', 1);
                                        $set('duration_unit', 'hari');

                                        if ($state) {
                                            $indicator = DamageIndicator::find($state);
                                            if ($indicator) {
                                                $set('measurement_type', $indicator->measurement_type);
                                            }
                                        }
                                    })
                                    ->helperText('Format: Sektor > Komponen > Tipe')
                                    ->columnSpanFull(),

                                Forms\Components\Hidden::make('measurement_type'),

                                // SUB-INDIKATOR CHECKBOX LIST
                                Forms\Components\CheckboxList::make('sub_indicator_ids')
                                    ->label('Sub-Indikator')
                                    ->options(function (callable $get) {
                                        $indicatorId = $get('indicator_id');
                                        if (!$indicatorId) return [];

                                        $indicator = DamageIndicator::find($indicatorId);
                                        if (!$indicator || !$indicator->has_sub_indicators) return [];

                                        return \App\Models\DamageSubIndicator::where('indicator_id', $indicatorId)
                                            ->pluck('name', 'id')
                                            ->toArray();
                                    })
                                    ->columns(2)
                                    ->gridDirection('row')
                                    ->bulkToggleable()
                                    ->helperText('Centang satu atau lebih sub-indikator')
                                    ->columnSpanFull()
                                    ->visible(fn (callable $get) => $get('indicator_id') && DamageIndicator::find($get('indicator_id'))?->has_sub_indicators),

                                Forms\Components\Toggle::make('is_checked')
                                    ->label('Tercentang')
                                    ->default(true)
                                    ->inline(false)
                                    ->columnSpanFull(),

                                // Fields for KERUSAKAN
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('component_count')
                                            ->label('Jumlah Komponen')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(0),

                                        Forms\Components\TextInput::make('damage_weight')
                                            ->label('Bobot (%)')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(100)
                                            ->suffix('%'),

                                        Forms\Components\TextInput::make('damage_multiplier')
                                            ->label('Nilai Pengali')
                                            ->numeric()
                                            ->default(1000)
                                            ->minValue(0),
                                    ])
                                    ->visible(fn (callable $get) => $get('measurement_type') === 'kerusakan')
                                    ->columnSpanFull(),

                                // Fields for KERUGIAN
                                Forms\Components\Grid::make(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('quantity')
                                            ->label('Jumlah')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(0),

                                        Forms\Components\TextInput::make('unit_price')
                                            ->label('Harga Satuan')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->minValue(0),

                                        Forms\Components\TextInput::make('duration')
                                            ->label('Durasi')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(0),

                                        Forms\Components\Select::make('duration_unit')
                                            ->label('Satuan Waktu')
                                            ->options([
                                                'hari' => 'Hari',
                                                'bulan' => 'Bulan',
                                                'tahun' => 'Tahun',
                                            ])
                                            ->default('hari'),
                                    ])
                                    ->visible(fn (callable $get) => $get('measurement_type') === 'kerugian')
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('notes')
                                    ->label('Catatan')
                                    ->maxLength(65535)
                                    ->rows(2)
                                    ->columnSpanFull()
                                    ->placeholder('Tambahkan catatan...'),
                            ])
                            ->columns(1)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string =>
                                isset($state['indicator_id'])
                                    ? DamageIndicator::find($state['indicator_id'])?->component ?? 'Indikator Baru'
                                    : 'Indikator Baru'
                            )
                            ->addActionLabel('Tambah Indikator')
                            ->reorderable(false)
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('report_title')
                    ->label('Laporan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(function ($record) {
                        try {
                            $sector = $record->sector?->name ?? '-';
                            $subDistrict = $record->subDistrict?->name ?? '-';
                            $village = $record->village?->name ?? '-';
                            return "{$sector} | {$subDistrict}, {$village}";
                        } catch (\Exception $e) {
                            return '-';
                        }
                    })
                    ->wrap(),

                Tables\Columns\TextColumn::make('indicators_list')
                    ->label('Indikator')
                    ->getStateUsing(function ($record) {
                        try {
                            if (!$record->relationLoaded('assessments') || $record->assessments->isEmpty()) {
                                return '-';
                            }

                            $indicators = $record->assessments
                                ->pluck('indicator.component')
                                ->filter()
                                ->unique()
                                ->take(2)
                                ->toArray();

                            $count = $record->assessments->count();

                            if (empty($indicators)) {
                                return "{$count} indikator";
                            }

                            $text = implode(', ', $indicators);
                            if ($count > 2) {
                                $remaining = $count - 2;
                                $text .= " +{$remaining} lainnya";
                            }

                            return $text;
                        } catch (\Exception $e) {
                            return '-';
                        }
                    })
                    ->wrap()
                    ->tooltip(function ($record) {
                        try {
                            if (!$record->relationLoaded('assessments')) {
                                return null;
                            }

                            $allIndicators = $record->assessments
                                ->pluck('indicator.component')
                                ->filter()
                                ->unique()
                                ->join(', ');

                            return $allIndicators ?: null;
                        } catch (\Exception $e) {
                            return null;
                        }
                    }),

                Tables\Columns\TextColumn::make('status_check')
                    ->label('Status Penilaian')
                    ->getStateUsing(function ($record) {
                        try {
                            if (!$record->relationLoaded('assessments')) {
                                return '0/0 tercentang';
                            }

                            $total = $record->assessments->count();
                            $checked = $record->assessments->where('is_checked', true)->count();
                            return "{$checked}/{$total} tercentang";
                        } catch (\Exception $e) {
                            return '0/0 tercentang';
                        }
                    })
                    ->badge()
                    ->color(function ($record) {
                        try {
                            if (!$record->relationLoaded('assessments') || $record->assessments->isEmpty()) {
                                return 'gray';
                            }

                            $total = $record->assessments->count();
                            $checked = $record->assessments->where('is_checked', true)->count();

                            if ($checked === 0) return 'danger';
                            if ($checked === $total) return 'success';
                            return 'warning';
                        } catch (\Exception $e) {
                            return 'gray';
                        }
                    }),

                Tables\Columns\TextColumn::make('damage_value')
                    ->label('Total Kerusakan')
                    ->getStateUsing(function ($record) {
                        try {
                            $value = 0;

                            if ($record->relationLoaded('loss') && $record->loss) {
                                $value = $record->loss->total_damage_value ?? 0;
                            }

                            return 'Rp ' . number_format($value, 0, ',', '.');
                        } catch (\Exception $e) {
                            return 'Rp 0';
                        }
                    })
                    ->color('danger')
                    ->sortable(query: function ($query, $direction) {
                        return $query->join('post_disaster_losses', 'post_disaster_reports.id', '=', 'post_disaster_losses.post_disaster_report_id', 'left')
                            ->orderBy('post_disaster_losses.total_damage_value', $direction);
                    }),

                Tables\Columns\TextColumn::make('loss_value')
                    ->label('Total Kerugian')
                    ->getStateUsing(function ($record) {
                        try {
                            $value = 0;

                            if ($record->relationLoaded('loss') && $record->loss) {
                                $value = $record->loss->total_loss_value ?? 0;
                            }

                            return 'Rp ' . number_format($value, 0, ',', '.');
                        } catch (\Exception $e) {
                            return 'Rp 0';
                        }
                    })
                    ->color('warning')
                    ->sortable(query: function ($query, $direction) {
                        return $query->join('post_disaster_losses', 'post_disaster_reports.id', '=', 'post_disaster_losses.post_disaster_report_id', 'left')
                            ->orderBy('post_disaster_losses.total_loss_value', $direction);
                    }),

                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total Nilai')
                    ->getStateUsing(function ($record) {
                        try {
                            $value = 0;

                            if ($record->relationLoaded('loss') && $record->loss) {
                                $value = $record->loss->total_value ?? 0;
                            }

                            return 'Rp ' . number_format($value, 0, ',', '.');
                        } catch (\Exception $e) {
                            return 'Rp 0';
                        }
                    })
                    ->weight('bold')
                    ->color('success')
                    ->sortable(query: function ($query, $direction) {
                        return $query->join('post_disaster_losses', 'post_disaster_reports.id', '=', 'post_disaster_losses.post_disaster_report_id', 'left')
                            ->orderBy('post_disaster_losses.total_value', $direction);
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('sector_id')
                    ->label('Sektor')
                    ->relationship('sector', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('subdistrict_id')
                    ->label('Kecamatan')
                    ->relationship('subDistrict', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->label('Edit Penilaian'),

                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus Semua Penilaian')
                        ->modalHeading('Hapus Semua Penilaian')
                        ->modalDescription('Apakah Anda yakin ingin menghapus semua penilaian untuk laporan ini?')
                        ->action(function ($record) {
                            try {
                                \Illuminate\Support\Facades\DB::beginTransaction();
                                $record->assessments()->delete();
                                $record->recalculateLosses();
                                \Illuminate\Support\Facades\DB::commit();
                            } catch (\Exception $e) {
                                \Illuminate\Support\Facades\DB::rollBack();
                                throw $e;
                            }
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Penilaian Terpilih')
                        ->action(function ($records) {
                            try {
                                \Illuminate\Support\Facades\DB::beginTransaction();
                                foreach ($records as $report) {
                                    $report->assessments()->delete();
                                    $report->recalculateLosses();
                                }
                                \Illuminate\Support\Facades\DB::commit();
                            } catch (\Exception $e) {
                                \Illuminate\Support\Facades\DB::rollBack();
                                throw $e;
                            }
                        }),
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
            'index' => Pages\ListPostDisasterAssessments::route('/'),
            'create' => Pages\CreatePostDisasterAssessment::route('/create'),
            'edit' => Pages\EditPostDisasterAssessment::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('assessments')
            ->with(['assessments.indicator', 'sector', 'subSector', 'subDistrict', 'village', 'loss'])
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
