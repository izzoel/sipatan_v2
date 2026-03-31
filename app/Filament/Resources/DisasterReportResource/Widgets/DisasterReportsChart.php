<?php

namespace App\Filament\Resources\DisasterReportResource\Widgets;

use App\Models\DisasterReport;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class DisasterReportsChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Laporan Bencana (6 Bulan Terakhir)';

    protected int | string | array $columnSpan = 2;

    protected static ?string $maxHeight = '300px';

    protected static ?string $pollingInterval = '60s';

    protected function getData(): array
    {
        $labels = [];
        $data = [];
        $finishedData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->translatedFormat('M Y');

            $total = DisasterReport::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();

            $finished = DisasterReport::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->where('status', 'finish')
                ->count();

            $data[] = $total;
            $finishedData[] = $finished;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Laporan',
                    'data' => $data,
                    'borderColor' => '#EF4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Selesai Ditangani',
                    'data' => $finishedData,
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
