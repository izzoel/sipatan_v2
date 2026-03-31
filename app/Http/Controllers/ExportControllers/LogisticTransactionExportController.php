<?php

namespace App\Http\Controllers\ExportControllers;

use App\Http\Controllers\Controller;
use App\Exports\LogisticTransactionsExport;
use App\Models\LogisticTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class LogisticTransactionExportController extends Controller
{
    /**
     * Export Logistic Transactions to Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            $records = $this->getFilteredRecords($request);
            $filename = 'Transaksi_Logistik_' . date('Y-m-d_His') . '.xlsx';

            $filePath = 'exports/' . $filename;
            Excel::store(new LogisticTransactionsExport($records), $filePath, 'public');

            $fullPath = storage_path('app/public/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception('Excel file was not created');
            }

            return response()->download($fullPath, $filename)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            \Log::error('Logistic Transaction Excel export error: ' . $e->getMessage());
            return back()->with('error', 'Gagal export Excel: ' . $e->getMessage());
        }
    }

    /**
     * Export Logistic Transactions to PDF
     */
    public function exportPdf(Request $request)
    {
        try {
            $transactions = $this->getFilteredRecords($request);
            $pdf = Pdf::loadView('exports.logistic-transactions-pdf', compact('transactions'));
            $pdf->setPaper('a4', 'landscape');
            $filename = 'Transaksi_Logistik_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            \Log::error('Logistic Transaction PDF export error: ' . $e->getMessage());
            return back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }

    /**
     * Export Logistic Transactions to Word
     */
    public function exportWord(Request $request)
    {
        try {
            $transactions = $this->getFilteredRecords($request);

            $phpWord = new PhpWord();

            $properties = $phpWord->getDocInfo();
            $properties->setCreator('BPBD System');
            $properties->setCompany('Badan Penanggulangan Bencana Daerah');
            $properties->setTitle('Transaksi Logistik');
            $properties->setDescription('Laporan Transaksi Logistik BPBD');

            $section = $phpWord->addSection([
                'marginLeft' => 800,
                'marginRight' => 800,
                'marginTop' => 800,
                'marginBottom' => 800,
                'orientation' => 'landscape',
            ]);

            // Header
            $header = $section->addHeader();
            $header->addText(
                'LAPORAN TRANSAKSI LOGISTIK',
                ['bold' => true, 'size' => 16, 'color' => '10B981'],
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

            $section->addTextBreak(1);

            // Summary
            $section->addText('RINGKASAN DATA', ['bold' => true, 'size' => 12, 'color' => '10B981']);
            $section->addTextBreak(1);

            $totalIn = $transactions->where('type', 'in')->count();
            $totalOut = $transactions->where('type', 'out')->count();
            $totalAmount = $transactions->sum(fn ($t) => $t->items->sum('total_price'));

            $summaryTable = $section->addTable([
                'borderSize' => 6,
                'borderColor' => 'CCCCCC',
                'cellMargin' => 80,
            ]);

            $summaryTable->addRow();
            $summaryTable->addCell(3000)->addText('Total Transaksi', ['bold' => true]);
            $summaryTable->addCell(2000)->addText($transactions->count(), ['bold' => true, 'color' => '10B981']);
            $summaryTable->addCell(3000)->addText('Transaksi Masuk', ['bold' => true]);
            $summaryTable->addCell(2000)->addText($totalIn, ['bold' => true, 'color' => '10B981']);

            $summaryTable->addRow();
            $summaryTable->addCell(3000)->addText('Transaksi Keluar', ['bold' => true]);
            $summaryTable->addCell(2000)->addText($totalOut, ['bold' => true, 'color' => 'EF4444']);
            $summaryTable->addCell(3000)->addText('Total Nilai', ['bold' => true]);
            $summaryTable->addCell(2000)->addText('Rp ' . number_format($totalAmount, 0, ',', '.'), ['bold' => true]);

            $section->addTextBreak(2);

            // Data Table
            $section->addText('DAFTAR TRANSAKSI', ['bold' => true, 'size' => 12, 'color' => '10B981']);
            $section->addTextBreak(1);

            $table = $section->addTable([
                'borderSize' => 6,
                'borderColor' => 'CCCCCC',
                'cellMargin' => 60,
            ]);

            // Header row
            $table->addRow(400);
            $headerCells = ['No', 'Jenis', 'Barang', 'Qty', 'Total Harga', 'NIK Penerima', 'Alamat', 'Catatan', 'Dibuat Oleh', 'Tanggal'];
            $cellWidths = [400, 800, 2500, 600, 1500, 1500, 2000, 2000, 1200, 1200];

            foreach ($headerCells as $i => $header) {
                $table->addCell($cellWidths[$i], ['bgColor' => '10B981'])->addText($header, ['bold' => true, 'color' => 'FFFFFF', 'size' => 9]);
            }

            // Data rows
            foreach ($transactions as $index => $transaction) {
                $bgColor = $index % 2 == 0 ? 'F0FDF4' : 'FFFFFF';
                $items = $transaction->items;
                $itemNames = $items->map(fn ($item) => $item->logisticsItem->name ?? '-')->implode(', ');
                $totalQty = $items->sum('quantity');
                $totalPrice = $items->sum('total_price');

                $table->addRow();
                $table->addCell($cellWidths[0], ['bgColor' => $bgColor])->addText($index + 1, ['size' => 8]);
                $table->addCell($cellWidths[1], ['bgColor' => $bgColor])->addText(
                    $transaction->type === 'in' ? 'MASUK' : 'KELUAR',
                    ['size' => 8, 'bold' => true, 'color' => $transaction->type === 'in' ? '10B981' : 'EF4444']
                );
                $table->addCell($cellWidths[2], ['bgColor' => $bgColor])->addText(substr($itemNames, 0, 50), ['size' => 8]);
                $table->addCell($cellWidths[3], ['bgColor' => $bgColor])->addText($totalQty, ['size' => 8]);
                $table->addCell($cellWidths[4], ['bgColor' => $bgColor])->addText('Rp ' . number_format($totalPrice, 0, ',', '.'), ['size' => 8]);
                $table->addCell($cellWidths[5], ['bgColor' => $bgColor])->addText($transaction->nik ?? '-', ['size' => 8]);
                $table->addCell($cellWidths[6], ['bgColor' => $bgColor])->addText(substr($transaction->alamat_lengkap ?? '-', 0, 40), ['size' => 8]);
                $table->addCell($cellWidths[7], ['bgColor' => $bgColor])->addText(substr($transaction->note ?? '-', 0, 40), ['size' => 8]);
                $table->addCell($cellWidths[8], ['bgColor' => $bgColor])->addText($transaction->creator->name ?? '-', ['size' => 8]);
                $table->addCell($cellWidths[9], ['bgColor' => $bgColor])->addText($transaction->created_at->format('d/m/Y'), ['size' => 8]);
            }

            // Footer
            $section->addTextBreak(2);
            $footer = $section->addFooter();
            $footer->addText(
                'Dokumen ini digenerate secara otomatis oleh sistem BPBD',
                ['size' => 8, 'color' => '888888'],
                ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
            );

            $filename = 'Transaksi_Logistik_' . date('Y-m-d_His') . '.docx';
            $temp_file = tempnam(sys_get_temp_dir(), $filename);

            $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save($temp_file);

            return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            \Log::error('Logistic Transaction Word export error: ' . $e->getMessage());
            return back()->with('error', 'Gagal export Word: ' . $e->getMessage());
        }
    }

    /**
     * Get filtered records based on request parameters
     */
    private function getFilteredRecords(Request $request)
    {
        $query = LogisticTransaction::with(['items.logisticsItem', 'creator']);

        if ($request->has('ids')) {
            $ids = is_array($request->ids) ? $request->ids : explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
