<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DisasterReport;
use App\Models\LogisticsItem;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    /**
     * Get dashboard metrics for admin.
     */
    public function metrics(): JsonResponse
    {
        // Check if user is admin
        if (auth()->user()->roles !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        // Total disaster reports
        $totalReports = DisasterReport::count();

        // Total completed reports (status = 'finish')
        $totalCompleted = DisasterReport::where('status', 'finish')->count();

        // Total in-progress reports (status IN otw, process, accepted)
        $totalInProgress = DisasterReport::whereIn('status', ['otw', 'process', 'accepted'])->count();

        // Total users with role 'user'
        $totalUsers = User::where('roles', 'user')->count();

        // Stock summary - items that are low stock or expiring soon
        $stockSummary = LogisticsItem::select('id', 'name', 'code', 'current_stock', 'min_stock', 'expired_date', 'unit')
            ->get()
            ->map(function($item) {
                return [
                    'item_id' => $item->id,
                    'name' => $item->name,
                    'code' => $item->code,
                    'current_stock' => $item->current_stock,
                    'min_stock' => $item->min_stock,
                    'unit' => $item->unit,
                    'expired_date' => $item->expired_date,
                    'is_expired' => $item->isExpired(),
                    'expired_soon' => $item->isExpiringSoon(),
                    'is_low_stock' => $item->isLowStock(),
                ];
            })
            ->filter(function($item) {
                // Only include items that are low stock, expired, or expiring soon
                return $item['is_low_stock'] || $item['is_expired'] || $item['expired_soon'];
            })
            ->values();

        // Reports by status
        $reportsByStatus = DisasterReport::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return response()->json([
            'success' => true,
            'data' => [
                'total_reports' => $totalReports,
                'total_completed' => $totalCompleted,
                'total_in_progress' => $totalInProgress,
                'total_users' => $totalUsers,
                'stock_summary' => $stockSummary,
                'reports_by_status' => $reportsByStatus,
            ]
        ]);
    }
}
