<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDisasterIdentificationRequest;
use App\Http\Requests\UpdateDisasterIdentificationRequest;
use App\Models\DisasterIdentification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DisasterIdentificationController extends Controller
{
    /**
     * Display a listing of disaster identifications.
     */
    public function index(Request $request): JsonResponse
    {
        $query = DisasterIdentification::with([
            'disasterReport',
            'disasterCategory',
            'creator',
            'disasterVictims'
        ]);

        // Filter by disaster_report_id
        if ($request->has('disaster_report_id')) {
            $query->where('disaster_report_id', $request->disaster_report_id);
        }

        // Filter by date
        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        // Filter by created_by (tim_id)
        if ($request->has('tim_id')) {
            $query->where('created_by', $request->tim_id);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $identifications = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Identifications retrieved successfully',
            'data' => $identifications
        ]);
    }

    /**
     * Store a newly created disaster identification.
     */
    public function store(StoreDisasterIdentificationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        // Normalize damages: ensure quantity & estimated_loss are integers
        if (!empty($data['damages'])) {
            $data['damages'] = collect($data['damages'])->map(function ($item) {
                return [
                    'item' => $item['item'],
                    'quantity' => (int) $item['quantity'],
                    'estimated_loss' => (int) $item['estimated_loss'],
                ];
            })->toArray();
        }

        // Handle file uploads for attachments
        // Format: ["disaster-identifications/01K959Z49MS4KKK8ET56AT0RMS.jpg"]
        if ($request->hasFile('attachments')) {
            $attachmentPaths = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('disaster-identifications', 'public');
                $attachmentPaths[] = $path; // Store only the relative path
            }
            $data['attachments'] = $attachmentPaths;
        }

        $identification = DisasterIdentification::create($data);

        $identification->load([
            'disasterReport',
            'disasterCategory',
            'creator',
            'disasterVictims'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Identification created successfully',
            'data' => $identification
        ], 201);
    }

    /**
     * Display the specified disaster identification.
     */
    public function show(string $id): JsonResponse
    {
        $identification = DisasterIdentification::with([
            'disasterReport',
            'disasterCategory',
            'creator',
            'updater',
            'disasterVictims'
        ])->find($id);

        if (!$identification) {
            return response()->json([
                'success' => false,
                'message' => 'Identification not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Identification retrieved successfully',
            'data' => $identification
        ]);
    }

    /**
     * Update the specified disaster identification.
     */
    public function update(UpdateDisasterIdentificationRequest $request, string $id): JsonResponse
    {
        $identification = DisasterIdentification::find($id);

        if (!$identification) {
            return response()->json([
                'success' => false,
                'message' => 'Identification not found'
            ], 404);
        }

        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        // Normalize damages: ensure quantity & estimated_loss are integers
        if (!empty($data['damages'])) {
            $data['damages'] = collect($data['damages'])->map(function ($item) {
                return [
                    'item' => $item['item'],
                    'quantity' => (int) $item['quantity'],
                    'estimated_loss' => (int) $item['estimated_loss'],
                ];
            })->toArray();
        }

        // Handle file uploads for attachments
        // Format: ["disaster-identifications/01K959Z49MS4KKK8ET56AT0RMS.jpg"]
        if ($request->hasFile('attachments')) {
            $attachmentPaths = [];

            // Keep existing attachments
            $existingAttachments = $identification->attachments ?? [];

            // Add new attachments
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('disaster-identifications', 'public');
                $attachmentPaths[] = $path; // Store only the relative path
            }

            // Merge with existing attachments
            $data['attachments'] = array_merge($existingAttachments, $attachmentPaths);
        }

        $identification->update($data);

        $identification->load([
            'disasterReport',
            'disasterCategory',
            'creator',
            'updater',
            'disasterVictims'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Identification updated successfully',
            'data' => $identification
        ]);
    }

    /**
     * Remove the specified disaster identification.
     */
    public function destroy(string $id): JsonResponse
    {
        $identification = DisasterIdentification::find($id);

        if (!$identification) {
            return response()->json([
                'success' => false,
                'message' => 'Identification not found'
            ], 404);
        }

        // Check authorization - only creator or admin can delete
        if (auth()->user()->roles !== 'admin' && $identification->created_by !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this identification'
            ], 403);
        }

        $identification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Identification deleted successfully'
        ]);
    }
}
