<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LogisticsItemsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $items;

    public function __construct($items)
    {
        $this->items = $items;
    }

    public function collection()
    {
        return $this->items;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Code',
            'Name',
            'Unit',
            'Description',
            'Initial Stock',
            'Current Stock',
            'Min Stock',
            'Expired Date',
            'Status',
            'Created At',
            'Updated At',
        ];
    }

    public function map($item): array
    {
        // Determine status
        $status = 'Normal';
        if ($item->isExpired()) {
            $status = 'Expired';
        } elseif ($item->isLowStock()) {
            $status = 'Low Stock';
        } elseif ($item->isExpiringSoon()) {
            $status = 'Expiring Soon';
        }

        return [
            $item->id,
            $item->code,
            $item->name,
            $item->unit,
            $item->description ?? '-',
            $item->initial_stock,
            $item->current_stock,
            $item->min_stock,
            $item->expired_date ? $item->expired_date->format('d M Y') : '-',
            $status,
            $item->created_at->format('d M Y H:i'),
            $item->updated_at->format('d M Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 15,
            'C' => 30,
            'D' => 12,
            'E' => 35,
            'F' => 15,
            'G' => 15,
            'H' => 12,
            'I' => 15,
            'J' => 15,
            'K' => 18,
            'L' => 18,
        ];
    }
}
