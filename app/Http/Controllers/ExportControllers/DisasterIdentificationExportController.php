<?php

namespace App\Http\Controllers\ExportControllers;

use App\Http\Controllers\Controller;
use App\Models\DisasterIdentification;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Html;

class DisasterIdentificationExportController extends Controller
{
    /**
     * Export Disaster Identifications to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = DisasterIdentification::with([
            'disasterReport',
            'disasterCategory',
            'creator',
            'updater',
            'disasterVictims' // Load disaster victims relationship
        ]);

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $identifications = $query->orderBy('date', 'desc')->get();

        $pdf = Pdf::loadView('exports.disaster-identifications-pdf', [
            'identifications' => $identifications,
            'generatedAt' => now()->format('d M Y H:i'),
        ]);

        return $pdf->download('disaster-identifications-' . now()->format('Y-m-d-His') . '.pdf');
    }

    /**
     * Export Disaster Identifications to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = DisasterIdentification::with([
            'disasterReport',
            'disasterCategory',
            'creator',
            'updater',
            'disasterVictims' // Load disaster victims relationship
        ]);

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $identifications = $query->orderBy('date', 'desc')->get();

        return Excel::download(
            new \App\Exports\DisasterIdentificationsExport($identifications),
            'disaster-identifications-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }

    /**
     * Export Disaster Identifications to Word
     */
    public function exportWord(Request $request)
    {
        $query = DisasterIdentification::with([
            'disasterReport',
            'disasterCategory',
            'creator',
            'updater',
            'disasterVictims' // Load disaster victims relationship
        ]);

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $identifications = $query->orderBy('date', 'desc')->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // Add title
        $section->addText(
            'LAPORAN IDENTIFIKASI BENCANA',
            ['bold' => true, 'size' => 16],
            ['alignment' => 'center']
        );
        $section->addTextBreak(1);

        // Add generated timestamp
        $section->addText('Dibuat: ' . now()->format('d M Y H:i'), ['size' => 10]);
        $section->addText('Total Laporan: ' . $identifications->count(), ['size' => 10]);
        $section->addTextBreak(2);

        // Add each identification
        foreach ($identifications as $index => $item) {
            $section->addText(
                ($index + 1) . '. ' . ($item->disasterReport->title ?? 'N/A'),
                ['bold' => true, 'size' => 14, 'color' => '2c3e50']
            );
            $section->addTextBreak(1);

            // Basic Information
            $section->addText('Tanggal: ' . $item->date->format('d M Y'), ['size' => 11]);
            if ($item->time) {
                $section->addText('Waktu: ' . $item->time->format('H:i'), ['size' => 11]);
            }
            $section->addText('Kategori: ' . ($item->disasterCategory->name ?? 'N/A'), ['size' => 11]);
            $section->addText('Lokasi: ' . ($item->location_name ?? 'N/A'), ['size' => 11]);
            if ($item->latitude && $item->longitude) {
                $section->addText('Koordinat: ' . $item->latitude . ', ' . $item->longitude, ['size' => 11]);
            }
            $section->addTextBreak(1);

            // Detail Information
            if ($item->cause) {
                $section->addText('Penyebab:', ['bold' => true, 'size' => 11]);
                $section->addText($item->cause, ['size' => 11]);
                $section->addTextBreak(1);
            }

            if ($item->chronology) {
                $section->addText('Kronologi:', ['bold' => true, 'size' => 11]);
                $section->addText($item->chronology, ['size' => 11]);
                $section->addTextBreak(1);
            }

            // Disaster Victims (from disaster_victims table)
            if ($item->disasterVictims && $item->disasterVictims->count() > 0) {
                $section->addText('Data Korban per Kartu Keluarga:', ['bold' => true, 'size' => 11, 'color' => 'e74c3c']);
                $totalJiwa = 0;
                foreach ($item->disasterVictims as $victim) {
                    $section->addText(
                        '  • KK: ' . $victim->nomor_kk . ' (' . $victim->jumlah_jiwa . ' jiwa)',
                        ['size' => 11]
                    );
                    if ($victim->nama_kepala_keluarga) {
                        $section->addText('    Kepala Keluarga: ' . $victim->nama_kepala_keluarga, ['size' => 10]);
                    }
                    if ($victim->alamat) {
                        $section->addText('    Alamat: ' . $victim->alamat, ['size' => 10]);
                    }
                    if ($victim->no_hp) {
                        $section->addText('    No HP: ' . $victim->no_hp, ['size' => 10]);
                    }
                    if ($victim->keterangan) {
                        $section->addText('    Keterangan: ' . $victim->keterangan, ['size' => 10]);
                    }
                    $totalJiwa += $victim->jumlah_jiwa;
                }
                $section->addText(
                    'Total Korban: ' . $totalJiwa . ' jiwa dari ' . $item->disasterVictims->count() . ' KK',
                    ['bold' => true, 'size' => 11, 'color' => 'e74c3c']
                );
                $section->addTextBreak(1);
            }

            // Damages information
            if (!empty($item->damages) && is_array($item->damages)) {
                $section->addText('Detail Kerusakan:', ['bold' => true, 'size' => 11, 'color' => 'e74c3c']);
                foreach ($item->damages as $damage) {
                    $itemName = $damage['item'] ?? '-';
                    $quantity = $damage['quantity'] ?? 1;
                    $estimatedLoss = $damage['estimated_loss'] ?? 0;

                    $section->addText(
                        '  • ' . $itemName . ' (' . $quantity . ' unit): Rp ' . number_format($estimatedLoss, 0, ',', '.'),
                        ['size' => 11]
                    );
                }
                $section->addTextBreak(1);
            }

            // Total Losses
            $section->addText(
                'Total Estimasi Kerugian: Rp ' . number_format($item->losses ?? 0, 0, ',', '.'),
                ['bold' => true, 'size' => 11, 'color' => 'c0392b']
            );
            $section->addTextBreak(1);

            // Additional info
            if ($item->actions_taken) {
                $section->addText('Tindakan yang Sudah Dilakukan:', ['bold' => true, 'size' => 11]);
                $section->addText($item->actions_taken, ['size' => 11]);
                $section->addTextBreak(1);
            }

            if ($item->urgent_needs) {
                $section->addText('Kebutuhan Mendesak:', ['bold' => true, 'size' => 11]);
                $section->addText($item->urgent_needs, ['size' => 11]);
                $section->addTextBreak(1);
            }

            // Footer info
            $section->addText('Dibuat oleh: ' . ($item->creator->name ?? 'N/A'), ['size' => 10, 'color' => '7f8c8d']);
            $section->addText('Dibuat pada: ' . $item->created_at->format('d M Y H:i'), ['size' => 10, 'color' => '7f8c8d']);

            $section->addTextBreak(1);
            $section->addText('─────────────────────────────────────────────────────', ['color' => 'bdc3c7']);
            $section->addTextBreak(2);
        }

        // Save to temporary file
        $filename = 'laporan-identifikasi-bencana-' . now()->format('Y-m-d-His') . '.docx';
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
