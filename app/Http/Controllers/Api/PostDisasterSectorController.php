<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PostDisasterSector;
use App\Models\PostDisasterSubsector;
use App\Models\PostDisasterFacility;
use App\Models\PostDisasterInfrastructure;
use Illuminate\Http\JsonResponse;

class PostDisasterSectorController extends Controller
{
    /**
     * Get all sectors (for dropdown).
     */
    public function sectors(): JsonResponse
    {
        $sectors = PostDisasterSector::select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $sectors
        ]);
    }

    /**
     * Get subsectors by sector ID (for dependent dropdown).
     */
    public function subsectors(string $sectorId): JsonResponse
    {
        $subsectors = PostDisasterSubsector::select('id', 'name')
            ->where('sector_id', $sectorId)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subsectors
        ]);
    }

    /**
     * Get facilities by subsector ID (for dependent dropdown).
     */
    public function facilities(string $subsectorId): JsonResponse
    {
        $facilities = PostDisasterFacility::select('id', 'name')
            ->where('subsector_id', $subsectorId)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $facilities
        ]);
    }

    /**
     * Get infrastructures by facility ID (for dependent dropdown).
     */
    public function infrastructures(string $facilityId): JsonResponse
    {
        $infrastructures = PostDisasterInfrastructure::select('id', 'name')
            ->where('facility_id', $facilityId)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $infrastructures
        ]);
    }
}
