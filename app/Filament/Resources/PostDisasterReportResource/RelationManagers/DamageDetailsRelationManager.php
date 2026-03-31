<?php

namespace App\Filament\Resources\PostDisasterReportResource\RelationManagers;

use App\Models\DamageIndicator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

/**
 * RelationManager untuk mengelola Damage Details di PostDisasterReportResource
 *
 * Menampilkan checklist kerusakan yang terkait dengan laporan pasca bencana
 * Admin dapat menambah, mengedit, menghapus, dan mengekspor checklist
 */
class DamageDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'damageDetails';

    protected static ?string $title = 'Checklist Kerusakan';

    protected static ?string $label = 'Checklist Kerusakan';

    protected static ?string $pluralLabel = 'Checklist Kerusakan';

    protected static ?string $icon = 'heroicon-o-clipboard-document-check';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pilih Indikator Kerusakan')
                    ->description('Pilih indikator yang akan dicek untuk laporan ini')
                    ->schema([
                        Forms\Components\Select::make('damage_indicator_id')
                            ->label('Indikator Kerusakan')
                            ->options(function () {
                                $report = $this->getOwnerRecord();

                                // Ambil indikator yang sesuai dengan sektor laporan
                                return DamageIndicator::where('sector_id', $report->sector_id)
                                    ->with(['subsector', 'facility', 'infrastructure'])
                                    ->get()
                                    ->mapWithKeys(function ($indicator) {
                                        $label = $indicator->component;
                                        if ($indicator->subsector) {
                                            $label .= ' (' . $indicator->subsector->name . ')';
                                        }
                                        if ($indicator->facility) {
                                            $label .= ' - ' . $indicator->facility->name;
                                        }
                                        return [$indicator->id => $label];
                                    })
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $indicator = DamageIndicator::find($state);
                                    if ($indicator && $indicator->default_severity) {
                                        $set('damage_level', $indicator->default_severity);
                                    }
                                }
                            })
                            ->helperText('Pilih indikator yang sesuai dengan sektor laporan'),
                    ]),

                Forms\Components\Section::make('Penilaian Kerusakan')
                    ->description('Isi detail kerusakan yang ditemukan di lapangan')
                    ->schema([
                        Forms\Components\Select::make('damage_level')
                            ->label('Tingkat Kerusakan')
                            ->options([
                                'ringan' => 'Ringan',
                                'sedang' => 'Sedang',
                                'berat' => 'Berat',
                            ])
                            ->required()
                            ->helperText('Pilih tingkat kerusakan aktual di lapangan'),

                        Forms\Components\TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->helperText('Harga per satuan perbaikan/penggantian'),

                        Forms\Components\TextInput::make('total_damage_value')
                            ->label('Total Nilai Kerusakan')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->helperText('Total estimasi nilai kerusakan'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan')
                            ->maxLength(65535)
                            ->rows(3)
                            ->columnSpanFull()
                            ->helperText('Catatan tambahan dari tim lapangan'),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('damage_indicator_id')
            ->columns([
                Tables\Columns\TextColumn::make('damageIndicator.component')
                    ->label('Komponen')
                    ->searchable()
                    ->weight('medium')
                    ->sortable(),

                Tables\Columns\TextColumn::make('damageIndicator.sector.name')
                    ->label('Sektor')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('damageIndicator.subsector.name')
                    ->label('Subsektor')
                    ->badge()
                    ->color('gray')
                    ->toggleable()
                    ->placeholder('-'),

                Tables\Columns\BadgeColumn::make('damage_level')
                    ->label('Tingkat Kerusakan')
                    ->colors([
                        'success' => 'ringan',
                        'warning' => 'sedang',
                        'danger' => 'berat',
                    ])
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('total_damage_value')
                    ->label('Nilai Kerusakan')
                    ->money('IDR')
                    ->sortable()
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->money('IDR')
                            ->label('Total'),
                    ]),

                Tables\Columns\TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30)
                    ->toggleable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('damage_level')
                    ->label('Tingkat Kerusakan')
                    ->options([
                        'ringan' => 'Ringan',
                        'sedang' => 'Sedang',
                        'berat' => 'Berat',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Checklist')
                    ->icon('heroicon-o-plus')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['created_by'] = Auth::id();
                        $data['updated_by'] = Auth::id();
                        return $data;
                    })
                    ->successNotificationTitle('Checklist kerusakan berhasil ditambahkan'),

                Tables\Actions\Action::make('export_pdf')
                    ->label('Ekspor PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(function () {
                        return $this->exportPdf();
                    }),

                Tables\Actions\Action::make('export_excel')
                    ->label('Ekspor Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->action(function () {
                        return $this->exportExcel();
                    }),

                Tables\Actions\Action::make('export_word')
                    ->label('Ekspor Word')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->action(function () {
                        return $this->exportWord();
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['updated_by'] = Auth::id();
                        return $data;
                    })
                    ->successNotificationTitle('Checklist kerusakan berhasil diupdate'),

                Tables\Actions\DeleteAction::make()
                    ->successNotificationTitle('Checklist kerusakan berhasil dihapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada checklist kerusakan')
            ->emptyStateDescription('Tambahkan checklist kerusakan untuk melacak detail kerusakan pada laporan ini.')
            ->emptyStateIcon('heroicon-o-clipboard-document-check');
    }

    /**
     * Export checklist to PDF
     */
    protected function exportPdf()
    {
        $report = $this->getOwnerRecord();
        $damageDetails = $report->damageDetails()->with(['damageIndicator.sector', 'damageIndicator.subsector'])->get();

        $pdf = Pdf::loadView('exports.damage-details-pdf', [
            'report' => $report,
            'damageDetails' => $damageDetails,
            'totalDamage' => $damageDetails->sum('total_damage_value'),
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'checklist-kerusakan-' . $report->id . '-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export checklist to Excel
     */
    protected function exportExcel()
    {
        $report = $this->getOwnerRecord();

        return Excel::download(
            new \App\Exports\DamageDetailsExport($report->id),
            'checklist-kerusakan-' . $report->id . '-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export checklist to Word
     */
    protected function exportWord()
    {
        $report = $this->getOwnerRecord();
        $damageDetails = $report->damageDetails()->with(['damageIndicator.sector', 'damageIndicator.subsector'])->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // Header
        $section->addText('CHECKLIST KERUSAKAN', ['bold' => true, 'size' => 16]);
        $section->addText('Laporan Pasca Bencana', ['size' => 12]);
        $section->addTextBreak();

        // Info Laporan
        $section->addText('Judul Laporan: ' . $report->report_title, ['bold' => true]);
        $section->addText('Sektor: ' . $report->sector->name);
        $section->addText('Tanggal: ' . date('d F Y'));
        $section->addTextBreak();

        // Tabel
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '999999',
            'width' => 100 * 50,
            'unit' => 'pct',
        ]);

        // Header tabel
        $table->addRow();
        $table->addCell(500)->addText('No', ['bold' => true]);
        $table->addCell(3000)->addText('Komponen', ['bold' => true]);
        $table->addCell(2000)->addText('Tingkat Kerusakan', ['bold' => true]);
        $table->addCell(2500)->addText('Nilai Kerusakan', ['bold' => true]);
        $table->addCell(3000)->addText('Catatan', ['bold' => true]);

        // Data
        $no = 1;
        $total = 0;
        foreach ($damageDetails as $detail) {
            $table->addRow();
            $table->addCell(500)->addText($no++);
            $table->addCell(3000)->addText($detail->damageIndicator->component);
            $table->addCell(2000)->addText(ucfirst($detail->damage_level));
            $table->addCell(2500)->addText('Rp ' . number_format($detail->total_damage_value, 0, ',', '.'));
            $table->addCell(3000)->addText($detail->notes ?? '-');
            $total += $detail->total_damage_value;
        }

        // Total
        $table->addRow();
        $table->addCell(8000, ['gridSpan' => 3])->addText('TOTAL', ['bold' => true]);
        $table->addCell(2500)->addText('Rp ' . number_format($total, 0, ',', '.'), ['bold' => true]);
        $table->addCell(3000)->addText('');

        $filename = 'checklist-kerusakan-' . $report->id . '-' . date('Y-m-d') . '.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'phpword');

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
}
