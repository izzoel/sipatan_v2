<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PushNotificationController;
use App\Models\CompanyProfile;
use App\Models\DisasterReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DisasterReportController extends Controller
{
    //FOR USER ROLE

    /**
     * Create Disaster Report
     * user
     */
    public function createReport(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'disaster_category_id' => 'nullable|exists:disaster_categories,id',
            'description' => 'required|string',
            'latlong' => 'required|string',
            //'distance' => 'required|string',
            'location_name' => 'required|string',
            'image' => 'nullable|image|max:20480',
        ]);

        $user = Auth::user();

        $report = DB::transaction(function () use ($validated, $user) {
            $reportData = [
                'user_id' => $user->id,
                'title' => $validated['title'],
                'disaster_category_id' => $validated['disaster_category_id'] ?? null,
                'description' => $validated['description'],
                'latlong' => $validated['latlong'],
                //'distance' => $validated['distance'],
                'location_name' => $validated['location_name'],
                'source' => 'aplikasi',  // Otomatis set source untuk user
                'status' => 'sent',  // Default status
            ];

            [$latitude, $longitude] = explode(',', $validated['latlong']);

            $companyProfile = CompanyProfile::first();
            if ($companyProfile && $companyProfile->latitude && $companyProfile->longitude) {
                $reportData['distance'] = (new DisasterReport())->calculateDistance($latitude, $longitude, $companyProfile->latitude, $companyProfile->longitude);
            } else {
                Log::error('CompanyProfile missing or incomplete.');
                $reportData['distance'] = '0';
            }

            if (request()->has('image')) {
                $imagePath = request()->file('image')->store('images/disaster-reports', 'public');
                $reportData['image'] = $imagePath;
            }

            return DisasterReport::create($reportData);
        });

        // Send notification to all admins with error handling
        try {
            $notificationController = app(PushNotificationController::class);
            $notificationController->sendNotificationToAdmins(
                'Ada laporan bencana masuk',
                "{$validated['title']}"
            );
        } catch (\Exception $e) {
            Log::error('Failed to send notification to admins for new report', [
                'report_id' => $report->id,
                'error' => $e->getMessage()
            ]);
            // Continue execution even if notification fails
        }

        Log::info('Latlong received: ' . $validated['latlong']);

        return response()->json([
            'message' => 'Disaster report created successfully',
            'report' => $report,
        ], 201);
    }

    /**
     * Create Disaster Report for Tim
     * tim
     */
    public function createReportByTim(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'disaster_category_id' => 'nullable|exists:disaster_categories,id',
            'description' => 'required|string',
            'latlong' => 'required|string',
            'location_name' => 'required|string',
            'source' => 'required|string|max:255',
            'image' => 'nullable|image|max:20480',
        ]);

        $user = Auth::user();

        $report = DB::transaction(function () use ($validated, $user) {
            $reportData = [
                'user_id' => $user->id,
                'title' => $validated['title'],
                'disaster_category_id' => $validated['disaster_category_id'] ?? null,
                'description' => $validated['description'],
                'latlong' => $validated['latlong'],
                'location_name' => $validated['location_name'],
                'source' => $validated['source'],  // Source wajib diisi dari request
                'status' => 'sent',  // Default status
            ];

            [$latitude, $longitude] = explode(',', $validated['latlong']);

            $companyProfile = CompanyProfile::first();
            if ($companyProfile && $companyProfile->latitude && $companyProfile->longitude) {
                $reportData['distance'] = (new DisasterReport())->calculateDistance($latitude, $longitude, $companyProfile->latitude, $companyProfile->longitude);
            } else {
                Log::error('CompanyProfile missing or incomplete.');
                $reportData['distance'] = '0';
            }

            if (request()->has('image')) {
                $imagePath = request()->file('image')->store('images/disaster-reports', 'public');
                $reportData['image'] = $imagePath;
            }

            return DisasterReport::create($reportData);
        });

        // Send notification to all admins with error handling
        try {
            $notificationController = app(PushNotificationController::class);
            $notificationController->sendNotificationToAdmins(
                'Ada laporan bencana masuk dari Tim',
                "{$validated['title']}"
            );
        } catch (\Exception $e) {
            Log::error('Failed to send notification to admins for new report by Tim', [
                'report_id' => $report->id,
                'error' => $e->getMessage()
            ]);
            // Continue execution even if notification fails
        }

        Log::info('Latlong received: ' . $validated['latlong']);

        return response()->json([
            'message' => 'Disaster report created successfully by Tim',
            'report' => $report,
        ], 201);
    }

    /**
     * Create Disaster Report for Admin
     * admin
     */
    public function createReportByAdmin(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'disaster_category_id' => 'nullable|exists:disaster_categories,id',
            'description' => 'required|string',
            'latlong' => 'required|string',
            'location_name' => 'required|string',
            'source' => 'required|string|max:255',
            'image' => 'nullable|image|max:20480',
        ]);

        $user = Auth::user();

        $report = DB::transaction(function () use ($validated, $user) {
            $reportData = [
                'user_id' => $user->id,
                'title' => $validated['title'],
                'disaster_category_id' => $validated['disaster_category_id'] ?? null,
                'description' => $validated['description'],
                'latlong' => $validated['latlong'],
                'location_name' => $validated['location_name'],
                'source' => $validated['source'],  // Source wajib diisi dari request
                'status' => 'sent',  // Default status
            ];

            [$latitude, $longitude] = explode(',', $validated['latlong']);

            $companyProfile = CompanyProfile::first();
            if ($companyProfile && $companyProfile->latitude && $companyProfile->longitude) {
                $reportData['distance'] = (new DisasterReport())->calculateDistance($latitude, $longitude, $companyProfile->latitude, $companyProfile->longitude);
            } else {
                Log::error('CompanyProfile missing or incomplete.');
                $reportData['distance'] = '0';
            }

            if (request()->has('image')) {
                $imagePath = request()->file('image')->store('images/disaster-reports', 'public');
                $reportData['image'] = $imagePath;
            }

            return DisasterReport::create($reportData);
        });

        // Send notification to all admins (except the creator) with error handling
        try {
            $notificationController = app(PushNotificationController::class);
            $notificationController->sendNotificationToAdmins(
                'Ada laporan bencana masuk dari Admin',
                "{$validated['title']}"
            );
        } catch (\Exception $e) {
            Log::error('Failed to send notification to admins for new report by Admin', [
                'report_id' => $report->id,
                'error' => $e->getMessage()
            ]);
            // Continue execution even if notification fails
        }

        Log::info('Latlong received: ' . $validated['latlong']);

        return response()->json([
            'message' => 'Disaster report created successfully by Admin',
            'report' => $report,
        ], 201);
    }

    /**
     * Get history of disaster reports by logged-in user
     * user
     */
    public function reportHistory()
    {
        $user = Auth::user();
        $reports = DisasterReport::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

        return response()->json([
            'message' => 'Disaster report history retrieved successfully',
            'reports' => $reports,
        ], 200);
    }

    /**
     * Get disaster report details by disaster report ID
     * user
     */
    public function reportDetail($reportId)
    {
        $user = Auth::user();
        $report = DisasterReport::with(['user', 'admin', 'tim', 'fieldAssignments', 'category'])
            ->where('id', $reportId)
            ->where('user_id', $user->id)
            ->first();

        if (!$report) {
            return response()->json([
                'message' => 'Disaster report not found'
            ], 404);
        }

        $companyProfile = CompanyProfile::first();

        return response()->json([
            'message' => 'Disaster report details retrieved successfully',
            'report' => $this->formatReportDetail($report, $companyProfile),
        ], 200);
    }

    /**
     * Check disaster report status by disaster report ID
     * user
     */
    public function checkReportStatus($reportId)
    {
        $user = Auth::user();
        $report = DisasterReport::where('id', $reportId)
            ->where('user_id', $user->id)
            ->first();

        if (!$report) {
            return response()->json(['message' => 'Disaster report not found'], 404);
        }

        return response()->json([
            'message' => 'Disaster report status retrieved successfully',
            'status' => $report->status,
            'created_at' => $report->created_at,
            'updated_at' => $report->updated_at,
        ], 200);
    }

    //FOR ADMIN ROLE

    /**
     * Get all disaster reports by status 'pending'
     * admin
     */
    public function getReportsBySentStatus()
    {
        $reports = DisasterReport::where('status', 'sent')->with(['user', 'category'])->get();

        return response()->json([
            'message' => 'Pending disaster reports retrieved successfully',
            'reports' => $reports,
        ], 200);
    }

    /**
     * Get all disaster reports by status 'accepted'
     * admin
     */
    public function getReportsByAcceptedStatus()
    {
        $reports = DisasterReport::where('status', 'accepted')->with(['user', 'category'])->get();

        return response()->json([
            'message' => 'Accepted disaster reports retrieved successfully',
            'reports' => $reports,
        ], 200);
    }

    /**
     * Get all disaster reports by status 'progress'
     * admin
     */
    public function getReportsByProgressStatus()
    {
        $reports = DisasterReport::whereIn('status', ['accepted', 'otw', 'process',])->with(['user', 'category'])->get();

        return response()->json([
            'message' => 'Report with accepted, otw, or process disaster reports retrieved successfully',
            'reports' => $reports,
        ], 200);
    }

    /**
     * Get all disaster reports by status 'otw', 'process', or 'finish'
     * admin
     */
    public function getReportsByStatus()
    {
        $reports = DisasterReport::where('status', 'finish')->with(['user', 'category'])->get();

        return response()->json([
            'message' => 'Reports with status finish retrieved successfully',
            'reports' => $reports,
        ], 200);
    }

    /**
     * Update the status of a disaster report
     * admin
     */
    public function updateReportStatus(Request $request, $reportId)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:sent,accepted,otw,process,finish',
        ]);

        $report = DisasterReport::find($reportId);

        if (!$report) {
            return response()->json(['message' => 'Disaster report not found'], 404);
        }

        $report->status = $validated['status'];
        $report->save();

        // Translate status to Indonesian for user-friendly message
        $statusTranslation = [
            'sent' => 'telah diterima',
            'accepted' => 'telah diterima dan disetujui',
            'otw' => 'sedang dalam perjalanan tim',
            'process' => 'sedang dalam proses penanganan',
            'finish' => 'telah selesai ditangani',
        ];

        $statusMessage = $statusTranslation[$validated['status']] ?? $validated['status'];

        // Notify the report creator about the status update with error handling
        try {
            $notificationController = app(PushNotificationController::class);
            $notificationController->sendNotificationToUser(
                $report->user_id,
                'Status Laporan Anda Diperbarui',
                "Laporan Anda '{$report->title}' {$statusMessage}."
            );
        } catch (\Exception $e) {
            Log::error('Failed to send notification for status update', [
                'report_id' => $reportId,
                'user_id' => $report->user_id,
                'error' => $e->getMessage()
            ]);
            // Continue execution even if notification fails
        }

        return response()->json([
            'message' => 'Disaster report status updated successfully',
            'report' => $report,
        ], 200);
    }

    public function reportDetailAdmin($reportId)
    {
        $report = DisasterReport::with(['user', 'admin', 'tim', 'fieldAssignments', 'category'])
            ->where('id', $reportId)
            ->first();

        if (!$report) {
            return response()->json([
                'message' => 'Disaster report not found'
            ], 404);
        }

        $companyProfile = CompanyProfile::first();


        return response()->json([
            'message' => 'Disaster report details retrieved successfully',
            'report' => $this->formatReportDetail($report, $companyProfile),
        ], 200);
    }

    /**
     * Update Disaster Report by Admin
     * admin
     */
    public function updateDisasterReportByAdmin(Request $request, $reportId)
    {
        $report = DisasterReport::find($reportId);

        if (!$report) {
            return response()->json(['message' => 'Disaster report not found'], 404);
        }

        // Log incoming request for debugging
        Log::info('Update request received', [
            'reportId' => $reportId,
            'method' => $request->method(),
            'all_data' => $request->all(),
            'has_file' => $request->hasFile('image')
        ]);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'disaster_category_id' => 'nullable|exists:disaster_categories,id',
            'description' => 'nullable|string',
            'latlong' => 'nullable|string',
            'location_name' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:20480',
        ]);

        $reportData = [];

        // Use $request->has() instead of isset() to check for fields in request
        if ($request->has('title') && !is_null($request->input('title'))) {
            $reportData['title'] = $validated['title'];
        }

        if ($request->has('disaster_category_id')) {
            $reportData['disaster_category_id'] = $validated['disaster_category_id'];
        }

        if ($request->has('description') && !is_null($request->input('description'))) {
            $reportData['description'] = $validated['description'];
        }

        if ($request->has('location_name') && !is_null($request->input('location_name'))) {
            $reportData['location_name'] = $validated['location_name'];
        }

        if ($request->has('source') && !is_null($request->input('source'))) {
            $reportData['source'] = $validated['source'];
        }

        if ($request->has('latlong') && !is_null($request->input('latlong'))) {
            $reportData['latlong'] = $validated['latlong'];

            [$latitude, $longitude] = explode(',', $validated['latlong']);
            $companyProfile = CompanyProfile::first();
            if ($companyProfile && $companyProfile->latitude && $companyProfile->longitude) {
                $reportData['distance'] = (new DisasterReport())->calculateDistance($latitude, $longitude, $companyProfile->latitude, $companyProfile->longitude);
            } else {
                $reportData['distance'] = '0';
            }
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($report->image && \Storage::disk('public')->exists($report->image)) {
                \Storage::disk('public')->delete($report->image);
            }
            $imagePath = $request->file('image')->store('images/disaster-reports', 'public');
            $reportData['image'] = $imagePath;
        }

        // Check if there's any data to update
        if (empty($reportData)) {
            Log::warning('No data to update', ['reportId' => $reportId]);
            return response()->json([
                'message' => 'No data provided to update',
                'report' => $report,
            ], 400);
        }

        Log::info('Updating report with data', ['reportData' => $reportData]);

        $report->update($reportData);

        return response()->json([
            'message' => 'Disaster report updated successfully',
            'report' => $report->fresh(),
        ], 200);
    }

    /**
     * Update Disaster Report by Tim
     * tim
     */
    public function updateDisasterReportByTim(Request $request, $reportId)
    {
        $report = DisasterReport::find($reportId);

        if (!$report) {
            return response()->json(['message' => 'Disaster report not found'], 404);
        }

        // Log incoming request for debugging
        Log::info('Update request received (Tim)', [
            'reportId' => $reportId,
            'method' => $request->method(),
            'all_data' => $request->all(),
            'has_file' => $request->hasFile('image')
        ]);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'disaster_category_id' => 'nullable|exists:disaster_categories,id',
            'description' => 'nullable|string',
            'latlong' => 'nullable|string',
            'location_name' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:20480',
        ]);

        $reportData = [];

        // Use $request->has() instead of isset() to check for fields in request
        if ($request->has('title') && !is_null($request->input('title'))) {
            $reportData['title'] = $validated['title'];
        }

        if ($request->has('disaster_category_id')) {
            $reportData['disaster_category_id'] = $validated['disaster_category_id'];
        }

        if ($request->has('description') && !is_null($request->input('description'))) {
            $reportData['description'] = $validated['description'];
        }

        if ($request->has('location_name') && !is_null($request->input('location_name'))) {
            $reportData['location_name'] = $validated['location_name'];
        }

        if ($request->has('source') && !is_null($request->input('source'))) {
            $reportData['source'] = $validated['source'];
        }

        if ($request->has('latlong') && !is_null($request->input('latlong'))) {
            $reportData['latlong'] = $validated['latlong'];

            [$latitude, $longitude] = explode(',', $validated['latlong']);
            $companyProfile = CompanyProfile::first();
            if ($companyProfile && $companyProfile->latitude && $companyProfile->longitude) {
                $reportData['distance'] = (new DisasterReport())->calculateDistance($latitude, $longitude, $companyProfile->latitude, $companyProfile->longitude);
            } else {
                $reportData['distance'] = '0';
            }
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($report->image && \Storage::disk('public')->exists($report->image)) {
                \Storage::disk('public')->delete($report->image);
            }
            $imagePath = $request->file('image')->store('images/disaster-reports', 'public');
            $reportData['image'] = $imagePath;
        }

        // Check if there's any data to update
        if (empty($reportData)) {
            Log::warning('No data to update (Tim)', ['reportId' => $reportId]);
            return response()->json([
                'message' => 'No data provided to update',
                'report' => $report,
            ], 400);
        }

        Log::info('Updating report with data (Tim)', ['reportData' => $reportData]);

        $report->update($reportData);

        return response()->json([
            'message' => 'Disaster report updated successfully',
            'report' => $report->fresh(),
        ], 200);
    }

    /**
     * Delete Disaster Report by Admin
     * admin
     */
    public function deleteDisasterReportByAdmin($reportId)
    {
        $report = DisasterReport::find($reportId);

        if (!$report) {
            return response()->json(['message' => 'Disaster report not found'], 404);
        }

        // Delete image if exists
        if ($report->image && \Storage::disk('public')->exists($report->image)) {
            \Storage::disk('public')->delete($report->image);
        }

        $report->delete();

        return response()->json([
            'message' => 'Disaster report deleted successfully',
        ], 200);
    }

    /**
     * Delete Disaster Report by Tim
     * tim
     */
    public function deleteDisasterReportByTim($reportId)
    {
        $report = DisasterReport::find($reportId);

        if (!$report) {
            return response()->json(['message' => 'Disaster report not found'], 404);
        }

        // Delete image if exists
        if ($report->image && \Storage::disk('public')->exists($report->image)) {
            \Storage::disk('public')->delete($report->image);
        }

        $report->delete();

        return response()->json([
            'message' => 'Disaster report deleted successfully',
        ], 200);
    }

    /**
     * Get All Disaster Reports
     * admin, tim
     */
    public function getAllDisasterReports()
    {
        $reports = DisasterReport::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'All disaster reports retrieved successfully',
            'reports' => $reports,
        ], 200);
    }

    private function formatReportDetail(DisasterReport $report, $companyProfile)
    {
        $teamMembers = $report->getAssignedTeamMembers();

        return [
            'id' => $report->id,
            'user_id' => $report->user_id,
            'admin_id' => $report->admin_id,
            'tim_id' => $report->tim_id,
            'disaster_category_id' => $report->disaster_category_id,
            'title' => $report->title,
            'description' => $report->description,
            'latlong' => $report->latlong,
            'distance' => $report->distance,
            'location_name' => $report->location_name,
            'image' => $report->image,
            'source' => $report->source,
            'status' => $report->status,
            'created_at' => $report->created_at,
            'updated_at' => $report->updated_at,

            'user_name' => $report->user ? $report->user->name : null,
            'admin_name' => $report->admin ? $report->admin->name : null,
            'tim_name' => $report->tim ? $report->tim->name : null,
            'tim_phone' => $report->tim ? $report->tim->phone : null,
            'tim_address' => $report->tim ? $report->tim->address : null,
            'tim_image' => $report->tim ? $report->tim->image : null,

            'team_members' => $teamMembers,
            'field_assignments' => $report->fieldAssignments->map(function ($assignment) {
                    return [
                        'id' => $assignment->id,
                        'name' => $assignment->name,
                        'equipment_description' => $assignment->equipment_description,
                        'feedback_report' => $assignment->feedback_report,
                        'status' => $assignment->status,
                    ];
            }),

            'company_name' => $companyProfile ? $companyProfile->name : null,
            'company_address' => $companyProfile ? $companyProfile->address : null,
            'company_latitude' => $companyProfile ? $companyProfile->latitude : null,
            'company_longitude' => $companyProfile ? $companyProfile->longitude : null,
        ];
    }
}
