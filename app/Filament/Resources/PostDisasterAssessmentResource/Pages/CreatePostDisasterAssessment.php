<?php

namespace App\Filament\Resources\PostDisasterAssessmentResource\Pages;

use App\Filament\Resources\PostDisasterAssessmentResource;
use App\Models\PostDisasterAssessment;
use App\Models\PostDisasterReport;
use App\Models\DamageIndicator;
use App\Models\DamageSubIndicator;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreatePostDisasterAssessment extends CreateRecord
{
    protected static string $resource = PostDisasterAssessmentResource::class;

    // Override form untuk bulk creation
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Laporan')
                    ->description('Pilih laporan pasca bencana yang akan dinilai')
                    ->schema([
                        Forms\Components\Select::make('post_disaster_report_id')
                            ->label('Laporan Pasca Bencana')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live(onBlur: true)
                            ->options(PostDisasterReport::whereDoesntHave('assessments')
                                ->with('sector')
                                ->get()
                                ->mapWithKeys(function ($report) {
                                    $sectorName = $report->sector?->name ?? 'Sektor';
                                    return [$report->id => "{$report->report_title} ({$sectorName})"];
                                }))
                            ->helperText('Hanya laporan yang belum dinilai yang akan muncul di sini')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Daftar Penilaian Indikator')
                    ->description('Tambahkan satu atau lebih indikator untuk dinilai beserta sub-indikatornya')
                    ->schema([
                        Forms\Components\Repeater::make('assessments')
                            ->label('Penilaian')
                            ->schema([
                                Forms\Components\Select::make('indicator_id')
                                    ->label('Indikator')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live(onBlur: true)
                                    ->options(function (callable $get) {
                                        $reportId = $get('../../post_disaster_report_id');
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

                                Forms\Components\TextInput::make('measurement_type')
                                    ->label('Tipe')
                                    ->disabled()
                                    ->dehydrated()
                                    ->formatStateUsing(fn ($state) =>
                                        $state === 'kerusakan' ? 'Kerusakan' :
                                        ($state === 'kerugian' ? 'Kerugian' : '')
                                    )
                                    ->placeholder('Pilih indikator terlebih dahulu')
                                    ->columnSpanFull(),

                                Forms\Components\CheckboxList::make('sub_indicator_ids')
                                    ->label('Sub-Indikator')
                                    ->options(function (callable $get) {
                                        $indicatorId = $get('indicator_id');
                                        if (!$indicatorId) return [];

                                        $indicator = DamageIndicator::find($indicatorId);
                                        if (!$indicator || !$indicator->has_sub_indicators) return [];

                                        return DamageSubIndicator::where('indicator_id', $indicatorId)
                                            ->pluck('name', 'id')
                                            ->toArray();
                                    })
                                    ->columns(1)
                                    ->gridDirection('row')
                                    ->bulkToggleable()
                                    ->helperText('Centang satu atau lebih sub-indikator yang sesuai kondisi lapangan')
                                    ->columnSpanFull()
                                    ->visible(fn (callable $get) => $get('indicator_id') && DamageIndicator::find($get('indicator_id'))?->has_sub_indicators),

                                Forms\Components\Toggle::make('is_checked')
                                    ->label('Tercentang')
                                    ->default(true)
                                    ->inline(false)
                                    ->helperText('Centang jika indikator ini ditemukan/terpenuhi'),

                                // KERUSAKAN FIELDS
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('component_count')
                                            ->label('Jumlah Komponen')
                                            ->numeric()
                                            ->default(1)
                                            ->required(fn (callable $get) => $get('measurement_type') === 'kerusakan')
                                            ->minValue(0)
                                            ->live(onBlur: true),

                                        Forms\Components\TextInput::make('damage_weight')
                                            ->label('Bobot (%)')
                                            ->numeric()
                                            ->required(fn (callable $get) => $get('measurement_type') === 'kerusakan')
                                            ->minValue(0)
                                            ->maxValue(100)
                                            ->suffix('%')
                                            ->live(onBlur: true),

                                        Forms\Components\TextInput::make('damage_multiplier')
                                            ->label('Nilai Pengali')
                                            ->numeric()
                                            ->default(1000)
                                            ->required(fn (callable $get) => $get('measurement_type') === 'kerusakan')
                                            ->minValue(0)
                                            ->live(onBlur: true),
                                    ])
                                    ->visible(fn (callable $get) => $get('measurement_type') === 'kerusakan'),

                                // KERUGIAN FIELDS
                                Forms\Components\Grid::make(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('quantity')
                                            ->label('Jumlah')
                                            ->numeric()
                                            ->default(1)
                                            ->required(fn (callable $get) => $get('measurement_type') === 'kerugian')
                                            ->minValue(0)
                                            ->live(onBlur: true),

                                        Forms\Components\TextInput::make('unit_price')
                                            ->label('Harga Satuan')
                                            ->numeric()
                                            ->required(fn (callable $get) => $get('measurement_type') === 'kerugian')
                                            ->prefix('Rp')
                                            ->minValue(0)
                                            ->live(onBlur: true),

                                        Forms\Components\TextInput::make('duration')
                                            ->label('Durasi')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(0)
                                            ->live(onBlur: true),

                                        Forms\Components\Select::make('duration_unit')
                                            ->label('Satuan Waktu')
                                            ->options([
                                                'hari' => 'Hari',
                                                'bulan' => 'Bulan',
                                                'tahun' => 'Tahun',
                                            ])
                                            ->default('hari'),
                                    ])
                                    ->visible(fn (callable $get) => $get('measurement_type') === 'kerugian'),

                                Forms\Components\Textarea::make('notes')
                                    ->label('Catatan')
                                    ->maxLength(65535)
                                    ->rows(2)
                                    ->columnSpanFull()
                                    ->placeholder('Tambahkan catatan...'),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Indikator')
                            ->reorderable(false)
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string =>
                                $state['indicator_id']
                                    ? DamageIndicator::find($state['indicator_id'])?->component ?? 'Indikator'
                                    : 'Indikator Baru'
                            )
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // This will be handled in handleRecordCreation
        return $data;
    }

    protected function handleRecordCreation(array $data): \App\Models\PostDisasterReport
    {
        $reportId = $data['post_disaster_report_id'];
        $assessments = $data['assessments'] ?? [];

        DB::beginTransaction();

        try {
            foreach ($assessments as $assessmentData) {
                // Konversi sub_indicator_ids ke integer array
                if (isset($assessmentData['sub_indicator_ids']) && is_array($assessmentData['sub_indicator_ids'])) {
                    $assessmentData['sub_indicator_ids'] = array_map('intval', $assessmentData['sub_indicator_ids']);
                }

                PostDisasterAssessment::create([
                    'post_disaster_report_id' => $reportId,
                    'indicator_id' => $assessmentData['indicator_id'],
                    'sub_indicator_ids' => $assessmentData['sub_indicator_ids'] ?? [],
                    'measurement_type' => $assessmentData['measurement_type'],
                    'is_checked' => $assessmentData['is_checked'] ?? true,
                    'component_count' => $assessmentData['component_count'] ?? null,
                    'damage_weight' => $assessmentData['damage_weight'] ?? null,
                    'damage_multiplier' => $assessmentData['damage_multiplier'] ?? 1000,
                    'quantity' => $assessmentData['quantity'] ?? null,
                    'unit_price' => $assessmentData['unit_price'] ?? null,
                    'duration' => $assessmentData['duration'] ?? null,
                    'duration_unit' => $assessmentData['duration_unit'] ?? null,
                    'notes' => $assessmentData['notes'] ?? null,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }

            $report = PostDisasterReport::find($reportId);
            $report->recalculateLosses();

            DB::commit();

            // Return the report as the record for Filament
            return $report;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
