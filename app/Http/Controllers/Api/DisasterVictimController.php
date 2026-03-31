<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DisasterVictim;
use App\Models\DisasterIdentification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class DisasterVictimController extends Controller
{
    /**
     * Get all victims for a disaster identification
     */
    public function index(Request $request, string $identificationId): JsonResponse
    {
        $identification = DisasterIdentification::find($identificationId);

        if (!$identification) {
            return response()->json([
                'success' => false,
                'message' => 'Disaster identification not found'
            ], 404);
        }

        $victims = DisasterVictim::where('disaster_identification_id', $identificationId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Victims retrieved successfully',
            'data' => $victims
        ]);
    }

    /**
     * Store a new victim
     */
    public function store(Request $request, string $identificationId): JsonResponse
    {
        $identification = DisasterIdentification::find($identificationId);

        if (!$identification) {
            return response()->json([
                'success' => false,
                'message' => 'Disaster identification not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nomor_kk' => 'nullable|string|size:16',
            'jumlah_jiwa' => 'nullable|integer|min:1',
            'nama_kepala_keluarga' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $data['disaster_identification_id'] = $identificationId;

        $victim = DisasterVictim::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Victim created successfully',
            'data' => $victim
        ], 201);
    }

    /**
     * Show a specific victim
     */
    public function show(string $victimId): JsonResponse
    {
        $victim = DisasterVictim::with('disasterIdentification')->find($victimId);

        if (!$victim) {
            return response()->json([
                'success' => false,
                'message' => 'Victim not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Victim retrieved successfully',
            'data' => $victim
        ]);
    }

    /**
     * Update a victim
     */
    public function update(Request $request, string $victimId): JsonResponse
    {
        $victim = DisasterVictim::find($victimId);

        if (!$victim) {
            return response()->json([
                'success' => false,
                'message' => 'Victim not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nomor_kk' => 'sometimes|required|string|size:16',
            'jumlah_jiwa' => 'sometimes|required|integer|min:1',
            'nama_kepala_keluarga' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $victim->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Victim updated successfully',
            'data' => $victim
        ]);
    }

    /**
     * Delete a victim
     */
    public function destroy(string $victimId): JsonResponse
    {
        $victim = DisasterVictim::find($victimId);

        if (!$victim) {
            return response()->json([
                'success' => false,
                'message' => 'Victim not found'
            ], 404);
        }

        $victim->delete();

        return response()->json([
            'success' => true,
            'message' => 'Victim deleted successfully'
        ]);
    }
}
