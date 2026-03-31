<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostDisasterDamageDetailRequest;
use App\Http\Requests\UpdatePostDisasterDamageDetailRequest;
use App\Models\PostDisasterDamageDetail;
use App\Models\PostDisasterReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller untuk mengelola API Post Disaster Damage Details
 *
 * Endpoint ini digunakan oleh tim lapangan dan admin untuk mengelola
 * checklist kerusakan pada laporan pasca bencana
 */
class PostDisasterDamageDetailController extends Controller
{
    /**
     * Get all damage details for a specific post disaster report
     *
     * @param int $reportId
     * @return JsonResponse
     */
    public function index(int $reportId): JsonResponse
    {
        try {
            // Cek apakah laporan ada
            $report = PostDisasterReport::find($reportId);

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan pasca bencana tidak ditemukan.',
                ], 404);
            }

            // Authorization check (optional, bisa disesuaikan dengan kebutuhan)
            // Tim hanya bisa lihat laporan mereka sendiri, admin bisa lihat semua
            $user = Auth::user();
            if ($user->role === 'tim' && $report->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke laporan ini.',
                ], 403);
            }

            // Get damage details with relationships
            $damageDetails = PostDisasterDamageDetail::with([
                'damageIndicator' => function ($query) {
                    $query->with(['sector:id,name', 'subsector:id,name', 'facility:id,name', 'infrastructure:id,name']);
                },
                'creator:id,name',
                'updater:id,name',
            ])
                ->where('post_disaster_report_id', $reportId)
                ->orderBy('created_at', 'desc')
                ->get();

            // Calculate summary
            $summary = [
                'total_items' => $damageDetails->count(),
                'total_damage_value' => $damageDetails->sum('total_damage_value'),
                'damage_by_level' => [
                    'ringan' => $damageDetails->where('damage_level', 'ringan')->count(),
                    'sedang' => $damageDetails->where('damage_level', 'sedang')->count(),
                    'berat' => $damageDetails->where('damage_level', 'berat')->count(),
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Daftar checklist kerusakan berhasil diambil.',
                'data' => [
                    'report' => [
                        'id' => $report->id,
                        'report_title' => $report->report_title,
                    ],
                    'damage_details' => $damageDetails,
                    'summary' => $summary,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar checklist kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a new damage detail
     *
     * @param StorePostDisasterDamageDetailRequest $request
     * @param int $reportId
     * @return JsonResponse
     */
    public function store(StorePostDisasterDamageDetailRequest $request, int $reportId): JsonResponse
    {
        try {
            // Cek apakah laporan ada
            $report = PostDisasterReport::find($reportId);

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan pasca bencana tidak ditemukan.',
                ], 404);
            }

            // Authorization check
            $user = Auth::user();
            if ($user->role === 'tim' && $report->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke laporan ini.',
                ], 403);
            }

            // Cek apakah indikator sudah pernah dicek untuk laporan ini (unique constraint)
            $exists = PostDisasterDamageDetail::where('post_disaster_report_id', $reportId)
                ->where('damage_indicator_id', $request->damage_indicator_id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Indikator kerusakan ini sudah pernah dicek untuk laporan ini.',
                ], 422);
            }

            DB::beginTransaction();

            // Create damage detail
            $damageDetail = PostDisasterDamageDetail::create([
                'post_disaster_report_id' => $reportId,
                'damage_indicator_id' => $request->damage_indicator_id,
                'damage_level' => $request->damage_level,
                'unit_price' => $request->unit_price,
                'total_damage_value' => $request->total_damage_value,
                'notes' => $request->notes,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            // Load relationships
            $damageDetail->load([
                'damageIndicator' => function ($query) {
                    $query->with(['sector:id,name', 'subsector:id,name', 'facility:id,name', 'infrastructure:id,name']);
                },
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checklist kerusakan berhasil ditambahkan.',
                'data' => $damageDetail,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan checklist kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a damage detail
     *
     * @param UpdatePostDisasterDamageDetailRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePostDisasterDamageDetailRequest $request, int $id): JsonResponse
    {
        try {
            // Find damage detail
            $damageDetail = PostDisasterDamageDetail::with('postDisasterReport')->find($id);

            if (!$damageDetail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Checklist kerusakan tidak ditemukan.',
                ], 404);
            }

            // Authorization check
            $user = Auth::user();
            $report = $damageDetail->postDisasterReport;

            if ($user->role === 'tim' && $report->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengupdate checklist ini.',
                ], 403);
            }

            // Jika damage_indicator_id diubah, cek unique constraint
            if ($request->has('damage_indicator_id') && $request->damage_indicator_id != $damageDetail->damage_indicator_id) {
                $exists = PostDisasterDamageDetail::where('post_disaster_report_id', $damageDetail->post_disaster_report_id)
                    ->where('damage_indicator_id', $request->damage_indicator_id)
                    ->where('id', '!=', $id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Indikator kerusakan ini sudah pernah dicek untuk laporan ini.',
                    ], 422);
                }
            }

            DB::beginTransaction();

            // Update damage detail
            $damageDetail->update([
                'damage_indicator_id' => $request->damage_indicator_id ?? $damageDetail->damage_indicator_id,
                'damage_level' => $request->damage_level ?? $damageDetail->damage_level,
                'unit_price' => $request->unit_price ?? $damageDetail->unit_price,
                'total_damage_value' => $request->total_damage_value ?? $damageDetail->total_damage_value,
                'notes' => $request->notes ?? $damageDetail->notes,
                'updated_by' => $user->id,
            ]);

            // Load relationships
            $damageDetail->load([
                'damageIndicator' => function ($query) {
                    $query->with(['sector:id,name', 'subsector:id,name', 'facility:id,name', 'infrastructure:id,name']);
                },
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checklist kerusakan berhasil diupdate.',
                'data' => $damageDetail,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate checklist kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a damage detail
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            // Find damage detail
            $damageDetail = PostDisasterDamageDetail::with('postDisasterReport')->find($id);

            if (!$damageDetail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Checklist kerusakan tidak ditemukan.',
                ], 404);
            }

            // Authorization check
            $user = Auth::user();
            $report = $damageDetail->postDisasterReport;

            if ($user->role === 'tim' && $report->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk menghapus checklist ini.',
                ], 403);
            }

            DB::beginTransaction();

            $damageDetail->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checklist kerusakan berhasil dihapus.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus checklist kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single damage detail by ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $damageDetail = PostDisasterDamageDetail::with([
                'damageIndicator' => function ($query) {
                    $query->with(['sector:id,name', 'subsector:id,name', 'facility:id,name', 'infrastructure:id,name']);
                },
                'postDisasterReport:id,report_title',
                'creator:id,name',
                'updater:id,name',
            ])->find($id);

            if (!$damageDetail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Checklist kerusakan tidak ditemukan.',
                ], 404);
            }

            // Authorization check
            $user = Auth::user();
            if ($user->role === 'tim' && $damageDetail->postDisasterReport->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke checklist ini.',
                ], 403);
            }

            return response()->json([
                'success' => true,
                'message' => 'Detail checklist kerusakan berhasil diambil.',
                'data' => $damageDetail,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail checklist kerusakan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
