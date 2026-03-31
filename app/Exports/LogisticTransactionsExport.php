<?php

namespace App\Exports;

use App\Models\LogisticTransaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LogisticTransactionsExport implements FromCollection, WithHeadings, WithStyles, WithTitle, ShouldAutoSize, WithMapping, WithEvents
{
    protected $records;

    public function __construct($records = null)
    {
        $this->records = $records;
    }

    public function collection()
    {
        if ($this->records) {
            return collect($this->records);
        }

        return LogisticTransaction::with(['items.logisticsItem', 'creator'])->get();
    }

    public function map($transaction): array
    {
        try {
            $items = $transaction->items;
            $itemNames = $items->map(fn ($item) => $item->logisticsItem->name ?? '-')->implode(', ');
            $totalQty = $items->sum('quantity');
            $totalPrice = $items->sum('total_price');

            return [
                $transaction->id ?? '',
                $transaction->type === 'in' ? 'MASUK' : 'KELUAR',
                $itemNames ?: '-',
                $items->count(),
                $totalQty,
                'Rp ' . number_format($totalPrice, 0, ',', '.'),
                $this->getReferenceTypeLabel($transaction->reference_type),
                $transaction->reference_id ?? '-',
                $transaction->nik ?? '-',
                $transaction->alamat_lengkap ?? '-',
                $transaction->no_hp ?? '-',
                $transaction->note ?? '-',
                $transaction->creator ? $transaction->creator->name : '-',
                $transaction->created_at ? $transaction->created_at->format('d/m/Y H:i') : '',
            ];
        } catch (\Exception $e) {
            \Log::error('Error mapping transaction ID ' . ($transaction->id ?? 'unknown') . ': ' . $e->getMessage());
            return array_fill(0, 14, 'Error');
        }
    }

    public function headings(): array
    {
        return [
            'ID',
            'Jenis Transaksi',
            'Barang',
            'Jumlah Item',
            'Total Qty',
            'Total Harga',
            'Jenis Referensi',
            'ID Referensi',
            'NIK Penerima',
            'Alamat Penerima',
            'No HP Penerima',
            'Catatan',
            'Dibuat Oleh',
            'Tanggal',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        try {
            $sheet->getStyle('1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF10B981'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet->getRowDimension('1')->setRowHeight(25);

            return [];
        } catch (\Exception $e) {
            \Log::error('Error applying styles: ' . $e->getMessage());
            return [];
        }
    }

    public function title(): string
    {
        return 'Transaksi Logistik';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                try {
                    $sheet = $event->sheet->getDelegate();
                    $highestRow = $sheet->getHighestRow();
                    $highestColumn = $sheet->getHighestColumn();

                    $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['argb' => 'FFD3D3D3'],
                            ],
                        ],
                    ]);

                    for ($row = 2; $row <= $highestRow; $row++) {
                        if ($row % 2 == 0) {
                            $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->applyFromArray([
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['argb' => 'FFF0FDF4'],
                                ],
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error('Error in AfterSheet event: ' . $e->getMessage());
                }
            },
        ];
    }

    private function getReferenceTypeLabel($type)
    {
        return match($type) {
            'post_disaster_report' => 'Laporan Pasca Bencana',
            'disaster_report' => 'Laporan Bencana',
            'donation' => 'Donasi',
            default => $type ?? '-',
        };
    }
}
