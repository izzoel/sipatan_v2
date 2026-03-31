<?php

namespace App\Http\Controllers\ExportControllers;

use App\Http\Controllers\Controller;
use App\Models\PostDisasterReport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

class PostDisasterReportExportController extends Controller
{
    /**
     * Export Post-Disaster Reports to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = PostDisasterReport::with([
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'disasterCategory',
            'disasterReport',
            'assessments' => function($q) {
                $q->with(['indicator', 'indicator.subIndicators']);
            }
        ]);

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('exports.post-disaster-reports-pdf', [
            'reports' => $reports,
            'generatedAt' => now()->format('d M Y H:i'),
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('post-disaster-reports-' . now()->format('Y-m-d-His') . '.pdf');
    }

    /**
     * Export Post-Disaster Reports to Excel
     * Format: TABEL KERUSAKAN DAN KERUGIAN (sesuai standar BNPB)
     */
    public function exportExcel(Request $request)
    {
        $query = PostDisasterReport::with([
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'disasterCategory',
            'disasterReport',
            'assessments' => function($q) {
                $q->with(['indicator', 'indicator.subIndicators']);
            }
        ]);

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        return Excel::download(
            new \App\Exports\PostDisasterReportsExport($reports),
            'laporan-pasca-bencana-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }

    /**
     * Export Post-Disaster Reports to Word
     */
    public function exportWord(Request $request)
    {
        $query = PostDisasterReport::with([
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'disasterCategory',
            'disasterReport',
            'assessments' => function($q) {
                $q->with(['indicator', 'indicator.subIndicators']);
            }
        ]);

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginLeft' => 800,
            'marginRight' => 800,
            'marginTop' => 800,
            'marginBottom' => 800,
        ]);

        // Add title
        $section->addText(
            'TABEL KERUSAKAN DAN KERUGIAN',
            ['bold' => true, 'size' => 14],
            ['alignment' => Jc::CENTER]
        );

        // Add subtitle
        $section->addText(
            'PENGKAJIAN KEBUTUHAN PASCABENCANA - TAHUN ' . now()->year,
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER]
        );
        $section->addTextBreak(1);

        // Create table
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => 'CCCCCC',
            'cellMargin' => 50,
            'width' => 100 * 50,
            'unit' => 'pct'
        ]);

        // Table header
        $table->addRow(400);
        $table->addCell(1500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('No', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(3000, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Sektor/Sub Sektor Kegiatan', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(2500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Lokasi (Kecamatan/Desa)', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1200, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Volume RB', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1200, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Volume RS', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1200, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Volume RR', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1200, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Satuan', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Harga Satuan (Rp)', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Nilai Kerusakan Berat', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Nilai Kerusakan Sedang', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Nilai Kerusakan Ringan', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Nilai Kerusakan (Rp)', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Nilai Kerugian (Rp)', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(2200, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Total Kerusakan dan Kerugian', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);
        $table->addCell(2500, ['bgColor' => '0070C0', 'valign' => 'center'])->addText('Keterangan', ['bold' => true, 'color' => 'FFFFFF', 'size' => 8], ['alignment' => Jc::CENTER]);

        // Group by sector
        $groupedBySector = $reports->groupBy('sector_id');
        $no = 1;

        foreach ($groupedBySector as $sectorId => $sectorReports) {
            $firstReport = $sectorReports->first();
            $sectorName = $firstReport->sector->name ?? 'Tidak Ada Sektor';

            // Sector header row
            $table->addRow();
            $table->addCell(1500, ['bgColor' => 'F0F0F0'])->addText($no++, ['bold' => true, 'size' => 8], ['alignment' => Jc::CENTER]);
            $table->addCell(null, ['gridSpan' => 14, 'bgColor' => 'F0F0F0'])->addText(strtoupper($sectorName), ['bold' => true, 'size' => 8]);

            // Add reports for this sector
            foreach ($sectorReports as $report) {
                // Calculate volumes and values from assessments
                $volumeRB = 0; $volumeRS = 0; $volumeRR = 0;
                $nilaiRB = 0; $nilaiRS = 0; $nilaiRR = 0;

                if ($report->assessments && $report->assessments->count() > 0) {
                    foreach ($report->assessments as $assessment) {
                        if ($assessment->is_checked && $assessment->measurement_type === 'kerusakan') {
                            $componentCount = $assessment->component_count ?? 0;
                            $damageWeight = $assessment->damage_weight ?? 0;
                            $value = $assessment->value ?? 0;

                            // Kategorisasi berdasarkan bobot kerusakan
                            if ($damageWeight >= 70) {
                                $volumeRB += $componentCount;
                                $nilaiRB += $value;
                            } elseif ($damageWeight >= 30) {
                                $volumeRS += $componentCount;
                                $nilaiRS += $value;
                            } else {
                                $volumeRR += $componentCount;
                                $nilaiRR += $value;
                            }
                        }
                    }
                }

                // Main report row
                $table->addRow();
                $table->addCell(1500)->addText('', ['size' => 7]);
                $table->addCell(3000)->addText('  ' . ($report->subsector->name ?? $report->facility->name ?? $report->infrastructure->name ?? 'Detail Kerusakan'), ['size' => 7]);
                $table->addCell(2500)->addText(($report->subdistrict->name ?? '-') . ' / ' . ($report->village->name ?? '-'), ['size' => 7]);
                $table->addCell(1200)->addText($volumeRB > 0 ? (string)$volumeRB : '', ['size' => 7], ['alignment' => Jc::CENTER]);
                $table->addCell(1200)->addText($volumeRS > 0 ? (string)$volumeRS : '', ['size' => 7], ['alignment' => Jc::CENTER]);
                $table->addCell(1200)->addText($volumeRR > 0 ? (string)$volumeRR : '', ['size' => 7], ['alignment' => Jc::CENTER]);
                $table->addCell(1200)->addText($report->unit ?? '-', ['size' => 7], ['alignment' => Jc::CENTER]);
                $table->addCell(1500)->addText($report->unit_price ? number_format($report->unit_price, 0, ',', '.') : '-', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(1500)->addText($nilaiRB > 0 ? number_format($nilaiRB, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(1500)->addText($nilaiRS > 0 ? number_format($nilaiRS, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(1500)->addText($nilaiRR > 0 ? number_format($nilaiRR, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(2000)->addText($report->estimated_damage ? number_format($report->estimated_damage, 0, ',', '.') : '-', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(2000)->addText($report->estimated_loss ? number_format($report->estimated_loss, 0, ',', '.') : '-', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(2200)->addText($report->total_estimated ? number_format($report->total_estimated, 0, ',', '.') : '-', ['size' => 7], ['alignment' => Jc::RIGHT]);
                $table->addCell(2500)->addText($report->notes ?? '', ['size' => 7]);

                // Add assessment sub-rows
                if ($report->assessments && $report->assessments->count() > 0) {
                    foreach ($report->assessments as $assessment) {
                        if ($assessment->is_checked && $assessment->indicator) {
                            $damageWeight = $assessment->damage_weight ?? 0;
                            $componentCount = $assessment->component_count ?? 0;
                            $value = $assessment->value ?? 0;

                            // Determine damage level
                            $damageLevel = '';
                            if ($assessment->measurement_type === 'kerusakan') {
                                if ($damageWeight >= 70) {
                                    $damageLevel = ' (RB)';
                                } elseif ($damageWeight >= 30) {
                                    $damageLevel = ' (RS)';
                                } else {
                                    $damageLevel = ' (RR)';
                                }
                            }

                            // Get sub-indicator names
                            $subIndicatorNames = '';
                            if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
                                $subIndicators = \App\Models\DamageSubIndicator::whereIn('id', $assessment->sub_indicator_ids)
                                    ->pluck('name')
                                    ->toArray();
                                $subIndicatorNames = !empty($subIndicators) ? ' [' . implode(', ', $subIndicators) . ']' : '';
                            }

                            $table->addRow();
                            $table->addCell(1500)->addText('', ['size' => 7]);
                            $table->addCell(3000)->addText('    • ' . $assessment->indicator->component . $damageLevel . $subIndicatorNames, ['size' => 7]);
                            $table->addCell(2500)->addText('', ['size' => 7]);
                            $table->addCell(1200)->addText($assessment->measurement_type === 'kerusakan' && $damageWeight >= 70 ? (string)$componentCount : '', ['size' => 7], ['alignment' => Jc::CENTER]);
                            $table->addCell(1200)->addText($assessment->measurement_type === 'kerusakan' && $damageWeight >= 30 && $damageWeight < 70 ? (string)$componentCount : '', ['size' => 7], ['alignment' => Jc::CENTER]);
                            $table->addCell(1200)->addText($assessment->measurement_type === 'kerusakan' && $damageWeight < 30 ? (string)$componentCount : '', ['size' => 7], ['alignment' => Jc::CENTER]);
                            $table->addCell(1200)->addText('-', ['size' => 7], ['alignment' => Jc::CENTER]);
                            $table->addCell(1500)->addText('-', ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(1500)->addText($assessment->measurement_type === 'kerusakan' && $damageWeight >= 70 ? number_format($value, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(1500)->addText($assessment->measurement_type === 'kerusakan' && $damageWeight >= 30 && $damageWeight < 70 ? number_format($value, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(1500)->addText($assessment->measurement_type === 'kerusakan' && $damageWeight < 30 ? number_format($value, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(2000)->addText($assessment->measurement_type === 'kerusakan' ? number_format($value, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(2000)->addText($assessment->measurement_type === 'kerugian' ? number_format($value, 0, ',', '.') : '', ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(2200)->addText(number_format($value, 0, ',', '.'), ['size' => 7], ['alignment' => Jc::RIGHT]);
                            $table->addCell(2500)->addText($assessment->notes ?? '', ['size' => 7]);
                        }
                    }
                }
            }

            // Empty separator row
            $table->addRow(100);
            $table->addCell(null, ['gridSpan' => 15, 'bgColor' => 'F9F9F9'])->addText('');
        }

        // Add footer
        $section->addTextBreak(1);
        $section->addText('Dicetak pada: ' . now()->format('d F Y H:i') . ' WIB', ['size' => 8, 'color' => '666666']);

        // Save to temporary file
        $filename = 'post-disaster-reports-' . now()->format('Y-m-d-His') . '.docx';
        $tempFile = storage_path('app/temp/' . $filename);

        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0777, true);
        }

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        return response()->download($tempFile)->deleteFileAfterSend(true);
    }
}
