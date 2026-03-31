<?php

namespace App\Filament\Resources\DisasterReportResource\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\DisasterReport;

class DisasterStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Status Penanganan Laporan';

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getData(): array
    {
        $statuses = [
            'sent' => ['label' => 'Terkirim', 'color' => '#6B7280'],
            'otw' => ['label' => 'Dalam Perjalanan', 'color' => '#3B82F6'],
            'process' => ['label' => 'Diproses', 'color' => '#F59E0B'],
            'accepted' => ['label' => 'Diterima', 'color' => '#10B981'],
            'finish' => ['label' => 'Selesai', 'color' => '#059669'],
        ];

        $labels = [];
        $data = [];
        $colors = [];

        foreach ($statuses as $status => $info) {
            $count = DisasterReport::where('status', $status)->count();
            if ($count > 0) {
                $labels[] = $info['label'];
                $data[] = $count;
                $colors[] = $info['color'];
            }
        }

        // Jika tidak ada data
        if (empty($data)) {
            $labels = ['Belum ada data'];
            $data = [1];
            $colors = ['#E5E7EB'];
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah',
                    'data' => $data,
                    'backgroundColor' => $colors,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
