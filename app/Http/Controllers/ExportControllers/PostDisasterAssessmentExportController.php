<?php

namespace App\Http\Controllers\ExportControllers;

use App\Http\Controllers\Controller;
use App\Models\PostDisasterAssessment;
use App\Exports\PostDisasterAssessmentsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Font;
use Illuminate\Http\Request;

class PostDisasterAssessmentExportController extends Controller
{
    /**
     * Export to Excel (single or multiple)
     */
    public function exportExcel(Request $request)
    {
        try {
            $ids = $request->input('ids'); // Array of IDs atau null untuk semua

            if ($ids && is_array($ids)) {
                // Export selected items
                $query = PostDisasterAssessment::whereIn('id', $ids);
                $fileName = 'hasil-penilaian-' . count($ids) . '-items-' . date('Y-m-d-His') . '.xlsx';
            } else {
                // Export all
                $query = PostDisasterAssessment::query();
                $fileName = 'hasil-penilaian-semua-' . date('Y-m-d-His') . '.xlsx';
            }

            return Excel::download(new PostDisasterAssessmentsExport($query), $fileName);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export to PDF (single or multiple)
     */
    public function exportPdf(Request $request)
    {
        try {
            $ids = $request->input('ids');

            if ($ids && is_array($ids)) {
                $assessments = PostDisasterAssessment::with(['postDisasterReport.sector', 'indicator'])
                    ->whereIn('id', $ids)
                    ->get();
                $fileName = 'hasil-penilaian-' . count($ids) . '-items-' . date('Y-m-d-His') . '.pdf';
            } else {
                $assessments = PostDisasterAssessment::with(['postDisasterReport.sector', 'indicator'])
                    ->get();
                $fileName = 'hasil-penilaian-semua-' . date('Y-m-d-His') . '.pdf';
            }

            // Calculate totals
            $totalDamage = $assessments->where('measurement_type', 'kerusakan')->where('is_checked', true)->sum('value');
            $totalLoss = $assessments->where('measurement_type', 'kerugian')->where('is_checked', true)->sum('value');
            $grandTotal = $totalDamage + $totalLoss;

            $pdf = Pdf::loadView('exports.post-disaster-assessments-pdf', [
                'assessments' => $assessments,
                'totalDamage' => $totalDamage,
                'totalLoss' => $totalLoss,
                'grandTotal' => $grandTotal,
                'exportDate' => now()->format('d F Y H:i'),
            ]);

            $pdf->setPaper('a4', 'landscape');

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export to Word (single or multiple)
     */
    public function exportWord(Request $request)
    {
        try {
            $ids = $request->input('ids');

            if ($ids && is_array($ids)) {
                $assessments = PostDisasterAssessment::with(['postDisasterReport.sector', 'indicator'])
                    ->whereIn('id', $ids)
                    ->get();
                $fileName = 'hasil-penilaian-' . count($ids) . '-items-' . date('Y-m-d-His') . '.docx';
            } else {
                $assessments = PostDisasterAssessment::with(['postDisasterReport.sector', 'indicator'])
                    ->get();
                $fileName = 'hasil-penilaian-semua-' . date('Y-m-d-His') . '.docx';
            }

            $phpWord = new PhpWord();
            $section = $phpWord->addSection([
                'orientation' => 'landscape',
                'marginLeft' => 600,
                'marginRight' => 600,
                'marginTop' => 600,
                'marginBottom' => 600,
            ]);

            // Title
            $section->addText(
                'LAPORAN HASIL PENILAIAN PASCA BENCANA',
                ['bold' => true, 'size' => 16],
                ['alignment' => Jc::CENTER]
            );
            $section->addText(
                'Tanggal Export: ' . now()->format('d F Y H:i'),
                ['size' => 10],
                ['alignment' => Jc::CENTER]
            );
            $section->addTextBreak(1);

            // Table
            $table = $section->addTable([
                'borderSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 80,
                'alignment' => Jc::CENTER,
                'width' => 100 * 50
            ]);

            // Header
            $table->addRow(500);
            $table->addCell(500)->addText('No', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(3000)->addText('Laporan', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(1500)->addText('Sektor', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText('Indikator', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(2500)->addText('Sub-Indikator', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(1200)->addText('Tipe', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(1000)->addText('Status', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText('Nilai (Rp)', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(3000)->addText('Catatan', ['bold' => true], ['alignment' => Jc::CENTER]);

            // Data rows
            $no = 1;
            foreach ($assessments as $assessment) {
                // Get sub-indicator names
                $subIndicatorNames = '-';
                if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
                    $subIndicators = \App\Models\DamageSubIndicator::whereIn('id', $assessment->sub_indicator_ids)
                        ->pluck('name')
                        ->toArray();
                    $subIndicatorNames = implode(', ', $subIndicators);
                }

                $table->addRow();
                $table->addCell(500)->addText($no++, [], ['alignment' => Jc::CENTER]);
                $table->addCell(3000)->addText($assessment->postDisasterReport?->report_title ?? '-');
                $table->addCell(1500)->addText($assessment->postDisasterReport?->sector?->name ?? '-');
                $table->addCell(2000)->addText($assessment->indicator?->component ?? '-');
                $table->addCell(2500)->addText($subIndicatorNames);
                $table->addCell(1200)->addText(ucfirst($assessment->measurement_type), [], ['alignment' => Jc::CENTER]);
                $table->addCell(1000)->addText($assessment->is_checked ? 'Ya' : 'Tidak', [], ['alignment' => Jc::CENTER]);
                $table->addCell(2000)->addText(number_format($assessment->value ?? 0, 0, ',', '.'), [], ['alignment' => Jc::RIGHT]);
                $table->addCell(3000)->addText($assessment->notes ?? '-');
            }

            // Totals
            $totalDamage = $assessments->where('measurement_type', 'kerusakan')->where('is_checked', true)->sum('value');
            $totalLoss = $assessments->where('measurement_type', 'kerugian')->where('is_checked', true)->sum('value');
            $grandTotal = $totalDamage + $totalLoss;

            $section->addTextBreak(1);
            $section->addText('RINGKASAN NILAI', ['bold' => true, 'size' => 12]);
            $section->addText('Total Nilai Kerusakan: Rp ' . number_format($totalDamage, 0, ',', '.'));
            $section->addText('Total Nilai Kerugian: Rp ' . number_format($totalLoss, 0, ',', '.'));
            $section->addText('TOTAL KESELURUHAN: Rp ' . number_format($grandTotal, 0, ',', '.'), ['bold' => true]);

            // Save to temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'assessment_word_');
            $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save($tempFile);

            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export Word: ' . $e->getMessage()
            ], 500);
        }
    }
}
