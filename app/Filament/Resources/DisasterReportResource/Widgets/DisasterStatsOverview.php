<?php

namespace App\Filament\Resources\DisasterReportResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\DisasterReport;
use App\Models\EarlyWarning;
use App\Models\DisasterCategory;
use Carbon\Carbon;

class DisasterStatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        // User Stats
        $totalUsers = User::count();
        $totalAdmin = User::where('roles', 'admin')->count();
        $totalTeam = User::whereIn('status', ['member', 'leader'])->count();

        // Disaster Reports Stats
        $totalDisasterReports = DisasterReport::count();
        $totalDisasterFinished = DisasterReport::where('status', 'finish')->count();
        $totalDisasterPending = DisasterReport::whereIn('status', ['sent', 'otw', 'process'])->count();

        // This month comparison
        $thisMonth = DisasterReport::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $lastMonth = DisasterReport::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        $monthlyChange = $lastMonth > 0
            ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1)
            : ($thisMonth > 0 ? 100 : 0);

        // Early Warning Stats
        $totalEarlyWarnings = EarlyWarning::count();
        $upcomingWarnings = EarlyWarning::where('disaster_forecast_date', '>=', Carbon::today())->count();

        // Categories
        $totalCategories = DisasterCategory::count();

        return [
            Stat::make('Total Laporan Bencana', $totalDisasterReports)
                ->description($thisMonth . ' laporan bulan ini')
                ->descriptionIcon($monthlyChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($monthlyChange >= 0 ? 'danger' : 'success')
                ->chart($this->getMonthlyReportData())
                ->icon('heroicon-o-exclamation-triangle'),

            Stat::make('Laporan Selesai', $totalDisasterFinished)
                ->description(round(($totalDisasterFinished / max($totalDisasterReports, 1)) * 100, 1) . '% dari total')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->icon('heroicon-o-check-badge'),

            Stat::make('Sedang Diproses', $totalDisasterPending)
                ->description('Perlu ditangani')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->icon('heroicon-o-arrow-path'),

            Stat::make('Peringatan Dini', $totalEarlyWarnings)
                ->description($upcomingWarnings . ' peringatan aktif')
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color('info')
                ->icon('heroicon-o-bell-alert'),

            Stat::make('Total Pengguna', $totalUsers)
                ->description($totalAdmin . ' admin, ' . $totalTeam . ' tim')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->icon('heroicon-o-users'),

            Stat::make('Kategori Bencana', $totalCategories)
                ->description('Jenis bencana terdaftar')
                ->descriptionIcon('heroicon-m-tag')
                ->color('gray')
                ->icon('heroicon-o-rectangle-stack'),
        ];
    }

    private function getMonthlyReportData(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $data[] = DisasterReport::whereMonth('created_at', Carbon::now()->subMonths($i)->month)
                ->whereYear('created_at', Carbon::now()->subMonths($i)->year)
                ->count();
        }
        return $data;
    }
}
