<?php

namespace App\Http\Controllers\ExportControllers;

use App\Http\Controllers\Controller;
use App\Models\LogisticsItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

class LogisticsItemExportController extends Controller
{
    /**
     * Export Logistics Items to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = LogisticsItem::query();

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $items = $query->orderBy('code')->get();

        $pdf = Pdf::loadView('exports.logistics-items-pdf', [
            'items' => $items,
            'generatedAt' => now()->format('d M Y H:i'),
        ]);

        return $pdf->download('logistics-items-' . now()->format('Y-m-d-His') . '.pdf');
    }

    /**
     * Export Logistics Items to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = LogisticsItem::query();

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $items = $query->orderBy('code')->get();

        return Excel::download(
            new \App\Exports\LogisticsItemsExport($items),
            'logistics-items-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }

    /**
     * Export Logistics Items to Word
     */
    public function exportWord(Request $request)
    {
        $query = LogisticsItem::query();

        // Filter by IDs if provided
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $items = $query->orderBy('code')->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // Add title
        $section->addText(
            'LOGISTICS ITEMS REPORT',
            ['bold' => true, 'size' => 16],
            ['alignment' => Jc::CENTER]
        );
        $section->addTextBreak(1);

        // Add generated timestamp
        $section->addText('Generated: ' . now()->format('d M Y H:i'), ['size' => 10]);
        $section->addTextBreak(1);

        // Add table
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80
        ];
        $phpWord->addTableStyle('ItemsTable', $tableStyle);
        $table = $section->addTable('ItemsTable');

        // Add header row
        $table->addRow(500);
        $table->addCell(1000)->addText('Code', ['bold' => true]);
        $table->addCell(3000)->addText('Item Name', ['bold' => true]);
        $table->addCell(1500)->addText('Unit', ['bold' => true]);
        $table->addCell(1500)->addText('Current Stock', ['bold' => true]);
        $table->addCell(1500)->addText('Min Stock', ['bold' => true]);
        $table->addCell(2000)->addText('Expired Date', ['bold' => true]);
        $table->addCell(1500)->addText('Status', ['bold' => true]);

        // Add data rows
        foreach ($items as $item) {
            $table->addRow();
            $table->addCell(1000)->addText($item->code);
            $table->addCell(3000)->addText($item->name);
            $table->addCell(1500)->addText($item->unit);
            $table->addCell(1500)->addText($item->current_stock);
            $table->addCell(1500)->addText($item->min_stock);
            $table->addCell(2000)->addText($item->expired_date ? $item->expired_date->format('d M Y') : '-');

            // Determine status
            $status = 'Normal';
            if ($item->isExpired()) {
                $status = 'Expired';
            } elseif ($item->isLowStock()) {
                $status = 'Low Stock';
            } elseif ($item->isExpiringSoon()) {
                $status = 'Expiring Soon';
            }
            $table->addCell(1500)->addText($status);
        }

        $section->addTextBreak(1);
        $section->addText('Total Items: ' . $items->count(), ['bold' => true]);

        // Save to temporary file
        $filename = 'logistics-items-' . now()->format('Y-m-d-His') . '.docx';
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
