<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard BPBD Kab. Tapin';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    /**
     * Atur jumlah kolom untuk layout dashboard.
     */
    public function getColumns(): int | string | array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'lg' => 4,
            'xl' => 4,
        ];
    }

    /**
     * Daftar widget yang akan ditampilkan di dashboard.
     * Diatur dalam urutan yang lebih terstruktur.
     */
    public function getWidgets(): array
    {
        return [
            // Baris 1: Stats Overview (full width - 6 stats cards)
            \App\Filament\Resources\DisasterReportResource\Widgets\DisasterStatsOverview::class,

            // Baris 2: Charts dan Status (2 + 1 + 1 = 4 kolom)
            \App\Filament\Resources\DisasterReportResource\Widgets\DisasterReportsChart::class,
            \App\Filament\Resources\DisasterReportResource\Widgets\DisasterCategoryChart::class,
            \App\Filament\Resources\DisasterReportResource\Widgets\DisasterStatusChart::class,

            // Baris 3: Tabel Laporan Terbaru (2 kolom) + Chart Peringatan (1 + 1 kolom)
            \App\Filament\Resources\DisasterReportResource\Widgets\LatestDisasterReports::class,
            \App\Filament\Resources\EarlyWarningResource\Widgets\EarlyWarningCategoryChart::class,
            \App\Filament\Resources\EarlyWarningResource\Widgets\EarlyWarningSubdistrictChart::class,

            // Baris 4: Tabel Peringatan Dini Terbaru
            \App\Filament\Resources\EarlyWarningResource\Widgets\LatestEarlyWarnings::class,
        ];
    }
}
