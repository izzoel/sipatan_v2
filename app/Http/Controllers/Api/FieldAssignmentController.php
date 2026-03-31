<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PushNotificationController;
use App\Models\CompanyProfile;
use App\Models\DisasterReport;
use App\Models\FieldAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FieldAssignmentController extends Controller
{
    // FOR ADMIN ROLE

    /**
     * Get all field assignments
     */
    public function index()
    {
        $assignments = FieldAssignment::with(['teamLeader', 'disasterReport'])->get();

        return response()->json([
            'message' => 'All field assignments retrieved successfully',
            'data' => $assignments,
        ], 200);
    }

    /**
     * Create field assignment
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'report_id' => 'required|exists:disaster_reports,id',
            'name' => 'required',
            'team_leader' => 'required|exists:users,id',
            'team_member' => 'required|array',
            'team_member.*' => 'exists:users,id',
            'equipment_description' => 'nullable|string',
            'feedback_report' => 'nullable|string',
            'status' => 'in:process,finish',
        ]);

        // Update disaster report status and admin ID
        $disasterReport = DisasterReport::findOrFail($request->report_id);
        $disasterReport->status = 'otw';
        $disasterReport->admin_id = Auth::id();
        $disasterReport->tim_id = $request->team_leader; // Set the leader as the team ID
        $disasterReport->save();

        // Create field assignment
        $assignment = FieldAssignment::create([
            'report_id' => $request->report_id,
            'name' => $request->name,
            'team_leader' => $request->team_leader,
            'team_member' => json_encode($request->team_member), // Convert to JSON
            'equipment_description' => $request->equipment_description,
            'feedback_report' => $request->feedback_report,
            'status' => 'process', // Default status
        ]);

        $title = "Ada penugasan bencana untuk anda.";
        $message = "Penanganan bencanan dengan tim {$disasterReport->name}";

        $pushController = app(PushNotificationController::class);
        $pushController->sendNotificationToTeam($request->team_leader, $request->team_member, $title, $message);

        return response()->json([
            'message' => 'Field assignment created successfully',
            'data' => $assignment,
        ], 201);
    }

    /**
     * Get field assignment details by ID
     */
    public function show($id)
    {
        $assignment = FieldAssignment::with(['teamLeader', 'disasterReport'])->find($id);

        if (!$assignment) {
            return response()->json([
                'message' => 'Field assignment not found',
            ], 404);
        }

        $teamMembers = $assignment->getTeamMembersAttribute();

        return response()->json([
            'message' => 'Field assignment details retrieved successfully',
            'data' => [
                'assignment' => $assignment,
                'team_members' => $teamMembers,
            ],
        ], 200);
    }

    public function updateForAdmin(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'name' => 'sometimes|required',
            'team_leader' => 'sometimes|required|exists:users,id',
            'team_member' => 'sometimes|required|array',
            'team_member.*' => 'exists:users,id',
            'equipment_description' => 'nullable|string',
            'feedback_report' => 'nullable|string',
            'status' => 'sometimes|in:process,finish',
        ]);

        try {
            // Cari field assignment yang akan diupdate
            $assignment = FieldAssignment::findOrFail($id);

            // Update data field assignment terlebih dahulu
            $assignment->update([
                'name' => $request->name ?? $assignment->name,
                'team_leader' => $request->team_leader ?? $assignment->team_leader,
                'team_member' => $request->has('team_member') ? json_encode($request->team_member) : $assignment->team_member,
                'equipment_description' => $request->equipment_description ?? $assignment->equipment_description,
                'feedback_report' => $request->feedback_report ?? $assignment->feedback_report,
                'status' => $request->status ?? $assignment->status,
            ]);

            // Update disaster report jika ada perubahan yang relevan
            if ($assignment->disasterReport) {
                $disasterReport = $assignment->disasterReport;

                // Update status hanya jika status dikirim dalam request
                if ($request->has('status')) {
                    $disasterReport->status = $request->status == 'finish' ? 'finish' : 'otw';
                }

                // Update admin_id
                $disasterReport->admin_id = Auth::id();

                // Update tim_id hanya jika team_leader dikirim dalam request
                if ($request->has('team_leader')) {
                    $disasterReport->tim_id = $request->team_leader;
                }

                $disasterReport->save();
            }

            // Kirim notifikasi ke tim yang menghandle laporan
            if ($request->has('feedback_report') && !empty($request->feedback_report)) {
                $title = "Update dari admin";
                $message = $request->feedback_report;

                // team_member sudah array (dari cast model atau dari update)
                $teamMembers = is_array($assignment->team_member)
                    ? $assignment->team_member
                    : json_decode($assignment->team_member, true);

                $pushController = app(PushNotificationController::class);
                $pushController->sendNotificationToTeam(
                    $assignment->team_leader,
                    $teamMembers,
                    $title,
                    $message
                );
            }

            // Refresh assignment dengan relasi
            $assignment->load(['teamLeader', 'disasterReport']);

            return response()->json([
                'message' => 'Field assignment updated successfully',
                'data' => $assignment,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error updating field assignment: ' . $e->getMessage());

            return response()->json([
                'message' => 'Server Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Delete field assignment
     */
    public function destroy($id)
    {
        $assignment = FieldAssignment::find($id);

        if (!$assignment) {
            return response()->json([
                'message' => 'Field assignment not found',
            ], 404);
        }

        $assignment->delete();

        return response()->json([
            'message' => 'Field assignment deleted successfully',
        ], 200);
    }

    // FOR TIM ROLE

    /**
     * Get all field assignments by logged-in user and role tim
     */
    public function getByTeam()
    {
        $user = Auth::user();
        $assignments = FieldAssignment::where(function($query) use ($user) {
            // Check if the user is either a team leader or a team member
            $query->where('team_leader', $user->id)
            ->orWhereRaw('JSON_CONTAINS(team_member, ?)', [json_encode($user->id)]);
            })
            ->where('status', 'process')
            ->with(['disasterReport'])
            ->get();

        $companyProfile = CompanyProfile::first();

        return response()->json([
            'message' => 'Team assignments retrieved successfully',
            'data' => $assignments,
            'company_profile' => $companyProfile,
        ], 200);
    }

    /**
     * Get history of finished assignments by logged-in user and role tim
     */
    public function getHistory()
    {
        $user = Auth::user();
        $assignments = FieldAssignment::where(function($query) use ($user) {
            // Check if the user is either a team leader or a team member
            $query->where('team_leader', $user->id)
            ->orWhereRaw('JSON_CONTAINS(team_member, ?)', [json_encode($user->id)]);
            })
            ->where('status', 'finish')
            ->with(['disasterReport'])
            ->get();

        $companyProfile = CompanyProfile::first();

        return response()->json([
            'message' => 'Finished assignments history retrieved successfully',
            'data' => $assignments,
            'company_profile' => $companyProfile,
        ], 200);
    }

    /**
     * Update status and description of assignment
     */
    public function update(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'feedback_report' => 'nullable|string',
            'status' => 'in:process,finish',
        ]);

        // Find the field assignment
        $assignment = FieldAssignment::findOrFail($id);

        // Update assignment
        $assignment->update([
            'feedback_report' => $request->feedback_report,
            'status' => $request->status,
        ]);

        $disasterReport = DisasterReport::find($assignment->report_id);
        if ($disasterReport) {
            $disasterReport->status = $request->status;
            $disasterReport->save();
        }

        $title = "Update dari tim lapangan";
        $message = $disasterReport->status == 'process' ? $assignment->feedback_report : $disasterReport->status;

        $pushController = app(PushNotificationController::class);
        $pushController->sendNotificationToAdmins($title, $message);
        $pushController->sendNotificationToReporter($disasterReport->user_id, $title, $message);

        return response()->json([
            'message' => 'Field assignment updated successfully',
            'data' => $assignment,
        ], 200);
    }

    /**
     * Get assignment statistics for logged-in team member
     */
    public function getStatistics()
    {
        $user = Auth::user();

        // Query menggunakan whereRaw untuk JSON_CONTAINS yang lebih reliable
        $assignments = FieldAssignment::where(function($query) use ($user) {
            $query->where('team_leader', $user->id)
                  ->orWhereRaw('JSON_CONTAINS(team_member, ?)', [json_encode($user->id)]);
        })
        ->with(['disasterReport'])
        ->get();

        // Jika tidak ada data, return 404
        if ($assignments->isEmpty()) {
            return response()->json([
                'message' => 'Field assignment not found',
            ], 404);
        }

        // Hitung statistik
        $totalAssignments = $assignments->count();
        $completedAssignments = $assignments->where('status', 'finish')->count();
        $activeAssignments = $assignments->where('status', 'process')->count();
        $handledReports = $assignments->unique('report_id')->count();
        $equipmentUsed = $assignments
            ->whereNotNull('equipment_description')
            ->where('equipment_description', '!=', '')
            ->count();

        $completionRate = $totalAssignments > 0
            ? round(($completedAssignments / $totalAssignments) * 100, 2)
            : 0;

        return response()->json([
            'message' => 'Assignment statistics retrieved successfully',
            'data' => [
                'total_assignments' => $totalAssignments,
                'active_assignments' => $activeAssignments,
                'completed_assignments' => $completedAssignments,
                'handled_reports' => $handledReports,
                'equipment_used' => $equipmentUsed,
                'completion_rate_percent' => $completionRate,
            ],
        ], 200);
    }


}
