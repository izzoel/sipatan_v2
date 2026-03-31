<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostDisasterReportRequest;
use App\Http\Requests\UpdatePostDisasterReportRequest;
use App\Models\PostDisasterReport;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostDisasterReportController extends Controller
{
    /**
     * Display a listing of post-disaster reports.
     */
    public function index(Request $request): JsonResponse
    {
        $query = PostDisasterReport::with([
            'disasterCategory',
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'creator'
        ]);

        // Filter by sector
        if ($request->has('sector_id')) {
            $query->where('sector_id', $request->sector_id);
        }

        // Filter by subsector
        if ($request->has('subsector_id')) {
            $query->where('subsector_id', $request->subsector_id);
        }

        // Filter by facility
        if ($request->has('facility_id')) {
            $query->where('facility_id', $request->facility_id);
        }

        // Filter by subdistrict
        if ($request->has('subdistrict_id')) {
            $query->where('subdistrict_id', $request->subdistrict_id);
        }

        // Filter by village
        if ($request->has('village_id')) {
            $query->where('village_id', $request->village_id);
        }

        // Filter by damage level
        if ($request->has('damage_level')) {
            $query->where('damage_level', $request->damage_level);
        }

        // Filter by disaster category
        if ($request->has('disaster_category_id')) {
            $query->where('disaster_category_id', $request->disaster_category_id);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Search by report title or owner name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('report_title', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('owner_nik', 'like', "%{$search}%");
            });
        }

        $reports = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Post-disaster reports retrieved successfully',
            'data' => $reports
        ]);
    }

    /**
     * Store a newly created post-disaster report.
     */
    public function store(StorePostDisasterReportRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        // Handle multiple image uploads
        if ($request->hasFile('images')) {
            $imagePaths = [];

            foreach ($request->file('images') as $image) {
                // Generate unique filename using ULID
                $ulid = strtoupper(Str::ulid());
                $extension = $image->getClientOriginalExtension();
                $filename = $ulid . '.' . $extension;

                // Store to public disk in post-disaster-reports folder
                $path = $image->storeAs('post-disaster-reports', $filename, 'public');

                // Add to array
                $imagePaths[] = $path;
            }

            // Store as JSON array in database
            $data['images'] = $imagePaths;
        }

        $report = PostDisasterReport::create($data);

        $report->load([
            'disasterCategory',
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'creator'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post-disaster report created successfully',
            'data' => $report
        ], 201);
    }

    /**
     * Display the specified post-disaster report.
     */
    public function show(string $id): JsonResponse
    {
        $report = PostDisasterReport::with([
            'disasterReport',
            'disasterCategory',
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'creator',
            'updater'
        ])->find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Post-disaster report not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Post-disaster report retrieved successfully',
            'data' => $report
        ]);
    }

    /**
     * Update the specified post-disaster report.
     */
    public function update(UpdatePostDisasterReportRequest $request, string $id): JsonResponse
    {
        $report = PostDisasterReport::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Post-disaster report not found'
            ], 404);
        }

        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        // Handle multiple image uploads
        if ($request->hasFile('images')) {
            // Delete old images
            if ($report->images && is_array($report->images)) {
                foreach ($report->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $imagePaths = [];

            foreach ($request->file('images') as $image) {
                // Generate unique filename using ULID
                $ulid = strtoupper(Str::ulid());
                $extension = $image->getClientOriginalExtension();
                $filename = $ulid . '.' . $extension;

                // Store to public disk in post-disaster-reports folder
                $path = $image->storeAs('post-disaster-reports', $filename, 'public');

                // Add to array
                $imagePaths[] = $path;
            }

            // Store as JSON array in database
            $data['images'] = $imagePaths;
        }

        $report->update($data);

        $report->load([
            'disasterCategory',
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'creator',
            'updater'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post-disaster report updated successfully',
            'data' => $report
        ]);
    }

    /**
     * Remove the specified post-disaster report.
     */
    public function destroy(string $id): JsonResponse
    {
        $report = PostDisasterReport::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Post-disaster report not found'
            ], 404);
        }

        // Check authorization - only creator or admin can delete
        if (auth()->user()->roles !== 'admin' && $report->created_by !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this report'
            ], 403);
        }

        $report->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post-disaster report deleted successfully'
        ]);
    }

    /**
     * Get post-disaster reports that don't have assessments yet.
     *
     * This endpoint returns only reports that have not been assessed yet.
     * Reports with existing assessments will be excluded from the list.
     *
     * GET /api/post-disaster-reports/without-assessments
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function withoutAssessments(Request $request): JsonResponse
    {
        $query = PostDisasterReport::with([
            'disasterCategory',
            'sector',
            'subsector',
            'facility',
            'infrastructure',
            'subdistrict',
            'village',
            'creator'
        ])
        // Filter only reports that don't have any assessments
        ->whereDoesntHave('assessments');

        // Filter by sector
        if ($request->has('sector_id')) {
            $query->where('sector_id', $request->sector_id);
        }

        // Filter by subsector
        if ($request->has('subsector_id')) {
            $query->where('subsector_id', $request->subsector_id);
        }

        // Filter by facility
        if ($request->has('facility_id')) {
            $query->where('facility_id', $request->facility_id);
        }

        // Filter by subdistrict
        if ($request->has('subdistrict_id')) {
            $query->where('subdistrict_id', $request->subdistrict_id);
        }

        // Filter by village
        if ($request->has('village_id')) {
            $query->where('village_id', $request->village_id);
        }

        // Filter by disaster category
        if ($request->has('disaster_category_id')) {
            $query->where('disaster_category_id', $request->disaster_category_id);
        }

        // Search by report title or owner name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('report_title', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('owner_nik', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $reports = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Laporan pasca bencana yang belum dinilai berhasil diambil',
            'data' => $reports
        ], 200);
    }
}
