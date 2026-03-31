<?php

namespace App\Http\Controllers;

use App\Exports\DisasterReportsExport;
use App\Models\DisasterReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Font;

class DisasterReportExportController extends Controller
{
    /**
     * Export Disaster Reports to Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            \Log::info('Starting Excel export');

            $records = $this->getFilteredRecords($request);
            \Log::info('Filtered records count: ' . $records->count());

            $filename = 'Laporan_Bencana_' . date('Y-m-d_His') . '.xlsx';
            \Log::info('Generating Excel file: ' . $filename);

            // Use store method to save to disk first, then download
            $filePath = 'exports/' . $filename;
            Excel::store(new DisasterReportsExport($records), $filePath, 'public');

            \Log::info('Excel file stored successfully at: ' . $filePath);

            $fullPath = storage_path('app/public/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception('Excel file was not created at: ' . $fullPath);
            }

            \Log::info('Downloading file from: ' . $fullPath);

            return response()->download($fullPath, $filename)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            \Log::error('Excel export error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'error' => 'Excel export failed',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Export Disaster Reports to PDF
     */
    public function exportPdf(Request $request)
    {
        $reports = $this->getFilteredRecords($request);

        $pdf = Pdf::loadView('exports.disaster-reports-pdf', compact('reports'));
        $pdf->setPaper('a4', 'landscape');

        $filename = 'Laporan_Bencana_' . date('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Disaster Reports to Word
     */
    public function exportWord(Request $request)
    {
        $reports = $this->getFilteredRecords($request);

        $phpWord = new PhpWord();

        // Set document properties
        $properties = $phpWord->getDocInfo();
        $properties->setCreator('BPBD System');
        $properties->setCompany('Badan Penanggulangan Bencana Daerah');
        $properties->setTitle('Laporan Bencana');
        $properties->setDescription('Laporan Data Bencana BPBD');
        $properties->setCategory('Report');

        // Add section
        $section = $phpWord->addSection([
            'marginLeft' => 1000,
            'marginRight' => 1000,
            'marginTop' => 1000,
            'marginBottom' => 1000,
        ]);

        // Add header
        $header = $section->addHeader();
        $header->addText(
            'LAPORAN DATA BENCANA',
            ['bold' => true, 'size' => 16, 'color' => '4472C4'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
        $header->addText(
            'BADAN PENANGGULANGAN BENCANA DAERAH',
            ['size' => 12, 'color' => '666666'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
        $header->addText(
            'Dicetak pada: ' . date('d F Y, H:i:s') . ' WIB',
            ['size' => 9, 'color' => '888888'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Add spacing
        $section->addTextBreak(1);

        // Add summary box
        $section->addText('RINGKASAN DATA', ['bold' => true, 'size' => 12, 'color' => '4472C4']);
        $section->addTextBreak(1);

        $summaryTable = $section->addTable([
            'borderSize' => 6,
            'borderColor' => 'CCCCCC',
            'cellMargin' => 80,
            'width' => 100 * 50,
        ]);

        $summaryTable->addRow();
        $summaryTable->addCell(2500)->addText('Total Laporan', ['bold' => true]);
        $summaryTable->addCell(2500)->addText($reports->count(), ['size' => 12, 'color' => '4472C4', 'bold' => true]);
        $summaryTable->addCell(2500)->addText('Terkirim', ['bold' => true]);
        $summaryTable->addCell(2500)->addText($reports->where('status', 'sent')->count(), ['size' => 12, 'color' => '4472C4', 'bold' => true]);

        $summaryTable->addRow();
        $summaryTable->addCell(2500)->addText('Dalam Proses', ['bold' => true]);
        $summaryTable->addCell(2500)->addText($reports->whereIn('status', ['accepted', 'otw', 'process'])->count(), ['size' => 12, 'color' => '4472C4', 'bold' => true]);
        $summaryTable->addCell(2500)->addText('Selesai', ['bold' => true]);
        $summaryTable->addCell(2500)->addText($reports->where('status', 'finish')->count(), ['size' => 12, 'color' => '4472C4', 'bold' => true]);

        $section->addTextBreak(2);

        // Add main title
        $section->addText('DAFTAR LAPORAN BENCANA', ['bold' => true, 'size' => 12, 'color' => '4472C4']);
        $section->addTextBreak(1);

        // Create table
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => 'CCCCCC',
            'cellMargin' => 80,
            'width' => 100 * 50,
        ]);

        // Add header row
        $table->addRow(500);
        $table->addCell(500, ['bgColor' => '4472C4'])->addText('No', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(2000, ['bgColor' => '4472C4'])->addText('Judul', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(1500, ['bgColor' => '4472C4'])->addText('Kategori', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(1500, ['bgColor' => '4472C4'])->addText('Pelapor', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(3000, ['bgColor' => '4472C4'])->addText('Deskripsi', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(1500, ['bgColor' => '4472C4'])->addText('Lokasi', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(800, ['bgColor' => '4472C4'])->addText('Jarak', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(1200, ['bgColor' => '4472C4'])->addText('Status', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(1500, ['bgColor' => '4472C4'])->addText('Tim', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
        $table->addCell(1500, ['bgColor' => '4472C4'])->addText('Tanggal', ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);

        // Add data rows
        foreach ($reports as $index => $report) {
            $bgColor = $index % 2 == 0 ? 'F8F9FA' : 'FFFFFF';

            $table->addRow();
            $table->addCell(500, ['bgColor' => $bgColor])->addText($index + 1, ['size' => 9]);
            $table->addCell(2000, ['bgColor' => $bgColor])->addText($report->title, ['size' => 9, 'bold' => true]);
            $table->addCell(1500, ['bgColor' => $bgColor])->addText($report->category ? $report->category->name : '-', ['size' => 9]);
            $table->addCell(1500, ['bgColor' => $bgColor])->addText(
                ($report->user ? $report->user->name : '-') . "\n" .
                ($report->user ? $report->user->phone : ''),
                ['size' => 8]
            );
            $table->addCell(3000, ['bgColor' => $bgColor])->addText(substr($report->description, 0, 150) . '...', ['size' => 8]);
            $table->addCell(1500, ['bgColor' => $bgColor])->addText($report->location_name, ['size' => 9]);
            $table->addCell(800, ['bgColor' => $bgColor])->addText($report->distance . ' KM', ['size' => 9]);
            $table->addCell(1200, ['bgColor' => $bgColor])->addText($this->getStatusLabel($report->status), ['size' => 9]);
            $table->addCell(1500, ['bgColor' => $bgColor])->addText(
                ($report->tim ? $report->tim->name : '-') . "\n" .
                'Admin: ' . ($report->admin ? $report->admin->name : '-'),
                ['size' => 8]
            );
            $table->addCell(1500, ['bgColor' => $bgColor])->addText(
                $report->created_at->format('d/m/Y') . "\n" .
                $report->created_at->format('H:i'),
                ['size' => 8]
            );
        }

        // Add footer
        $section->addTextBreak(2);
        $footer = $section->addFooter();
        $footer->addText(
            'Dokumen ini digenerate secara otomatis oleh sistem BPBD Disaster Report',
            ['size' => 8, 'color' => '888888'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
        $footer->addText(
            '© ' . date('Y') . ' Badan Penanggulangan Bencana Daerah. All rights reserved.',
            ['size' => 8, 'color' => '888888'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Save to file
        $filename = 'Laporan_Bencana_' . date('Y-m-d_His') . '.docx';
        $temp_file = tempnam(sys_get_temp_dir(), $filename);

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }

    /**
     * Get filtered records based on request parameters
     */
    private function getFilteredRecords(Request $request)
    {
        $query = DisasterReport::with(['user', 'admin', 'tim', 'category']);

        // Filter by IDs if provided (for bulk actions)
        if ($request->has('ids')) {
            $ids = is_array($request->ids) ? $request->ids : explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range if provided
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get status label in Indonesian
     */
    private function getStatusLabel($status)
    {
        return match($status) {
            'sent' => 'Terkirim',
            'accepted' => 'Diterima',
            'otw' => 'Dalam Perjalanan',
            'process' => 'Dalam Proses',
            'finish' => 'Selesai',
            default => ucfirst($status),
        };
    }
}
