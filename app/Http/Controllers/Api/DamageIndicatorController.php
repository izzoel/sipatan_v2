<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DamageIndicator;
use App\Models\DamageSubIndicator;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * Controller untuk mengelola API Damage Indicators
 *
 * Endpoint ini digunakan oleh tim lapangan untuk mendapatkan daftar indikator kerusakan
 * yang dapat digunakan sebagai checklist saat melakukan penilaian kerusakan
 */
class DamageIndicatorController extends Controller
{
    /**
     * Get list of damage indicators with optional filters
     *
     * @param Request $request
     * @return JsonResponse
     *
     * Query Parameters:
     * - sector_id: Filter by sector ID (optional)
     * - subsector_id: Filter by subsector ID (optional)
     * - facility_id: Filter by facility ID (optional)
     * - infrastructure_id: Filter by infrastructure ID (optional)
     * - severity: Filter by default severity (ringan, sedang, berat) (optional)
     * - search: Search in component or description (optional)
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = DamageIndicator::with([
                'sector:id,name',
                'subsector:id,name',
                'facility:id,name',
                'infrastructure:id,name',
            ]);

            // Filter berdasarkan sector_id
            if ($request->has('sector_id') && $request->sector_id) {
                $query->where('sector_id', $request->sector_id);
            }

            // Filter berdasarkan subsector_id
            if ($request->has('subsector_id') && $request->subsector_id) {
                $query->where('subsector_id', $request->subsector_id);
            }

            // Filter berdasarkan facility_id
            if ($request->has('facility_id') && $request->facility_id) {
                $query->where('facility_id', $request->facility_id);
            }

            // Filter berdasarkan infrastructure_id
            if ($request->has('infrastructure_id') && $request->infrastructure_id) {
                $query->where('infrastructure_id', $request->infrastructure_id);
            }

            // Filter berdasarkan severity
            if ($request->has('severity') && $request->severity) {
                if (in_array($request->severity, ['ringan', 'sedang', 'berat'])) {
                    $query->where('default_severity', $request->severity);
                }
            }

            // Search dalam component atau description
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('component', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Urutkan berdasarkan weight (descending) dan component (ascending)
            $query->orderBy('weight', 'desc')
                ->orderBy('component', 'asc');

            // Pagination atau get all
            if ($request->has('per_page') && $request->per_page) {
                $indicators = $query->paginate($request->per_page);

                return response()->json([
                    'success' => true,
                    'message' => 'Daftar indikator kerusakan berhasil diambil.',
                    'data' => $indicators->items(),
                    'pagination' => [
                        'current_page' => $indicators->currentPage(),
                        'last_page' => $indicators->lastPage(),
                        'per_page' => $indicators->perPage(),
                        'total' => $indicators->total(),
                    ],
                ], 200);
            } else {
                $indicators = $query->get();

                return response()->json([
                    'success' => true,
                    'message' => 'Daftar indikator kerusakan berhasil diambil.',
                    'data' => $indicators,
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar indikator kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single damage indicator by ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $indicator = DamageIndicator::with([
                'sector:id,name',
                'subsector:id,name',
                'facility:id,name',
                'infrastructure:id,name',
            ])->find($id);

            if (!$indicator) {
                return response()->json([
                    'success' => false,
                    'message' => 'Indikator kerusakan tidak ditemukan.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Detail indikator kerusakan berhasil diambil.',
                'data' => $indicator,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail indikator kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get indicators grouped by sector
     * Berguna untuk menampilkan dropdown berjenjang di aplikasi
     *
     * @return JsonResponse
     */
    public function getBySectorGrouped(): JsonResponse
    {
        try {
            $indicators = DamageIndicator::with([
                'sector:id,name',
                'subsector:id,name',
                'facility:id,name',
                'infrastructure:id,name',
            ])
                ->orderBy('sector_id')
                ->orderBy('weight', 'desc')
                ->get()
                ->groupBy('sector.name');

            return response()->json([
                'success' => true,
                'message' => 'Daftar indikator kerusakan berhasil diambil.',
                'data' => $indicators,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar indikator kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get Sub-Indicators by Indicator ID
     *
     * Mendapatkan semua sub-indicators berdasarkan indicator_id
     * Endpoint ini digunakan untuk mendapatkan pilihan level kerusakan
     * (misal: Retak Ringan, Retak Sedang, Retak Berat)
     *
     * @param int $indicatorId
     * @return JsonResponse
     */
    public function getSubIndicators(int $indicatorId): JsonResponse
    {
        try {
            // Cek apakah indicator ada
            $indicator = DamageIndicator::find($indicatorId);

            if (!$indicator) {
                return response()->json([
                    'success' => false,
                    'message' => 'Damage indicator tidak ditemukan.',
                ], 404);
            }

            // Ambil sub-indicators berdasarkan indicator_id
            $subIndicators = DamageSubIndicator::where('indicator_id', $indicatorId)
                ->orderBy('default_weight', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data sub-indicators berhasil diambil.',
                'data' => $subIndicators,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sub-indicators.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
