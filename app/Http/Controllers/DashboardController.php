<?php

namespace App\Http\Controllers;

use App\Models\DisasterReport;
use App\Models\EarlyWarning;
use App\Models\FieldAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Menghitung total admin dan super admin
        $totalAdmin = User::where('roles', 'admin')->count();
        $totalSuperAdmin = User::where('roles', 'super_admin')->count();

        // Menghitung total masyarakat, member, dan leader
        $totalPeople = User::where('status', 'people')->count();
        $totalMember = User::where('status', 'member')->count();
        $totalLeader = User::where('status', 'leader')->count();

        // Menghitung total Disaster Report berdasarkan status
        $totalDisasterReports = DisasterReport::count();
        $totalDisasterFinished = DisasterReport::where('status', 'finish')->count();
        $totalDisasterPending = DisasterReport::where('status', 'sent')->count();
        $totalDisasterProcess = DisasterReport::where('status', 'process')->count();
        $totalDisasterOtw = DisasterReport::where('status', 'otw')->count();

        // Menghitung Field Assignment berdasarkan status
        $totalFieldAssignmentProcess = FieldAssignment::where('status', 'process')->count();
        $totalFieldAssignmentFinish = FieldAssignment::where('status', 'finish')->count();

        // Statistik laporan bencana per hari dan per bulan
        $disasterReportsDaily = DisasterReport::whereDate('created_at', Carbon::today())->count();
        $disasterReportsMonthly = DisasterReport::whereMonth('created_at', Carbon::now()->month)->count();

        // Mengambil 5 early warning terbaru
        $latestEarlyWarnings = EarlyWarning::latest()->take(4)->get();

        // Mengirimkan data ke view
        return view('pages.app.dashboard', [
            'totalAdmin' => $totalAdmin,
            'totalSuperAdmin' => $totalSuperAdmin,
            'totalPeople' => $totalPeople,
            'totalMember' => $totalMember,
            'totalLeader' => $totalLeader,
            'totalDisasterReports' => $totalDisasterReports,
            'totalDisasterFinished' => $totalDisasterFinished,
            'totalDisasterPending' => $totalDisasterPending,
            'totalDisasterProcess' => $totalDisasterProcess,
            'totalDisasterOtw' => $totalDisasterOtw,
            'totalFieldAssignmentProcess' => $totalFieldAssignmentProcess,
            'totalFieldAssignmentFinish' => $totalFieldAssignmentFinish,
            'disasterReportsDaily' => $disasterReportsDaily,
            'disasterReportsMonthly' => $disasterReportsMonthly,
            'latestEarlyWarnings' => $latestEarlyWarnings
        ]);
    }
}
