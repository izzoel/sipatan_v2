<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostDisasterAssessmentRequest;
use App\Http\Requests\UpdatePostDisasterAssessmentRequest;
use App\Models\DamageIndicator;
use App\Models\PostDisasterAssessment;
use App\Models\PostDisasterReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostDisasterAssessmentController extends Controller
{
    /**
     * Get list of assessments or detailed assessment for specific report
     *
     * GET /api/post-disaster-assessments (list all assessments grouped by report)
     * GET /api/post-disaster-assessments?report_id=1 (detailed view for specific report)
     * GET /api/post-disaster-assessments?report_id=1&measurement_type=kerusakan (filtered by type)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'report_id' => 'nullable|exists:post_disaster_reports,id',
                'measurement_type' => 'nullable|in:kerusakan,kerugian',
            ]);

            $reportId = $request->report_id;
            $measurementType = $request->measurement_type;

            // If no report_id, return list of assessments grouped by report
            if (!$reportId) {
                return $this->getAssessmentsList($measurementType);
            }

            // If report_id provided, return detailed view for that report
            return $this->getDetailedAssessment($reportId, $measurementType);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data assessment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get list of assessments grouped by report
     *
     * @param string|null $measurementType
     * @return JsonResponse
     */
    private function getAssessmentsList(?string $measurementType): JsonResponse
    {
        // Get all reports that have assessments
        $reportsQuery = PostDisasterReport::with([
            'sector',
            'subSector',
            'subDistrict',
            'village',
            'loss',
        ])->whereHas('assessments');

        // Filter by measurement type if provided
        if ($measurementType) {
            $reportsQuery->whereHas('assessments', function ($query) use ($measurementType) {
                $query->where('measurement_type', $measurementType);
            });
        }

        $reports = $reportsQuery->latest()->get();

        // Map reports with their assessments
        $assessmentsList = $reports->map(function ($report) use ($measurementType) {
            $assessmentsQuery = $report->assessments()
                ->with(['indicator.subIndicators']);

            if ($measurementType) {
                $assessmentsQuery->where('measurement_type', $measurementType);
            }

            $assessments = $assessmentsQuery->get();

            // Group assessments by measurement type
            $groupedAssessments = $assessments->groupBy('measurement_type');

            // Count indicators
            $indicatorCount = $assessments->count();
            $checkedCount = $assessments->where('is_checked', true)->count();

            // Get indicators list (similar to Filament resource)
            $indicatorsList = $assessments
                ->pluck('indicator.component')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            return [
                'id' => $report->id,
                'report_title' => $report->report_title,
                'disaster_type' => $report->disaster_type,
                'sector_name' => $report->sector->name ?? null,
                'sub_sector_name' => $report->subSector->name ?? null,
                'location' => [
                    'sub_district' => $report->subDistrict->name ?? null,
                    'village' => $report->village->name ?? null,
                ],
                'indicators_list' => $indicatorsList,
                'assessment_summary' => [
                    'total_indicators' => $indicatorCount,
                    'checked_indicators' => $checkedCount,
                    'has_damage_assessment' => $groupedAssessments->has('kerusakan'),
                    'has_loss_assessment' => $groupedAssessments->has('kerugian'),
                ],
                'totals' => [
                    'total_damage_value' => $report->loss ? $report->loss->total_damage_value : 0,
                    'total_loss_value' => $report->loss ? $report->loss->total_loss_value : 0,
                    'total_value' => $report->loss ? $report->loss->total_value : 0,
                    'computed_at' => $report->loss ? $report->loss->computed_at : null,
                ],
                'created_at' => $report->created_at,
                'updated_at' => $report->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar hasil penilaian berhasil diambil',
            'data' => $assessmentsList,
        ], 200);
    }

    /**
     * Get detailed assessment for specific report
     *
     * @param int $reportId
     * @param string|null $measurementType
     * @return JsonResponse
     */
    private function getDetailedAssessment(int $reportId, ?string $measurementType): JsonResponse
    {
        // Get report
        $report = PostDisasterReport::with(['sector', 'subSector', 'subDistrict', 'village'])->findOrFail($reportId);

        // Get indicators (filtered by sector_id and measurement_type if provided)
        $indicatorsQuery = DamageIndicator::with(['subIndicators'])
            ->where('sector_id', $report->sector_id)
            ->orderBy('measurement_type')
            ->orderBy('weight', 'desc');

        if ($measurementType) {
            $indicatorsQuery->where('measurement_type', $measurementType);
        }

        $indicators = $indicatorsQuery->get()->map(function ($indicator) {
            return [
                'id' => $indicator->id,
                'component' => $indicator->component,
                'description' => $indicator->description,
                'measurement_type' => $indicator->measurement_type,
                'has_sub_indicators' => $indicator->has_sub_indicators,
                'weight' => $indicator->weight,
                'sub_indicators' => $indicator->subIndicators->map(function ($subIndicator) {
                    return [
                        'id' => $subIndicator->id,
                        'name' => $subIndicator->name,
                        'description' => $subIndicator->description,
                        'default_weight' => $subIndicator->default_weight,
                        'default_duration_unit' => $subIndicator->default_duration_unit,
                    ];
                }),
            ];
        });

        // Get existing assessments for this report with full details
        $assessmentsQuery = PostDisasterAssessment::with(['indicator.subIndicators'])
            ->where('post_disaster_report_id', $reportId);

        if ($measurementType) {
            $assessmentsQuery->where('measurement_type', $measurementType);
        }

        $assessments = $assessmentsQuery->get()->map(function ($assessment) {
            // Get sub-indicators details
            $subIndicatorsDetails = [];
            if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
                $subIndicatorsDetails = $assessment->subIndicators->map(function ($subInd) {
                    return [
                        'id' => $subInd->id,
                        'name' => $subInd->name,
                        'description' => $subInd->description,
                        'default_weight' => $subInd->default_weight,
                        'default_duration_unit' => $subInd->default_duration_unit,
                    ];
                });
            }

            return [
                'id' => $assessment->id,
                'indicator_id' => $assessment->indicator_id,
                'indicator' => [
                    'id' => $assessment->indicator->id,
                    'component' => $assessment->indicator->component,
                    'description' => $assessment->indicator->description,
                    'measurement_type' => $assessment->indicator->measurement_type,
                ],
                'sub_indicator_ids' => $assessment->sub_indicator_ids ?? [],
                'sub_indicators' => $subIndicatorsDetails,
                'measurement_type' => $assessment->measurement_type,
                'is_checked' => $assessment->is_checked,
                'component_count' => $assessment->component_count,
                'damage_weight' => $assessment->damage_weight,
                'damage_multiplier' => $assessment->damage_multiplier,
                'quantity' => $assessment->quantity,
                'unit_price' => $assessment->unit_price,
                'duration' => $assessment->duration,
                'duration_unit' => $assessment->duration_unit,
                'value' => $assessment->value,
                'notes' => $assessment->notes,
                'created_at' => $assessment->created_at,
                'updated_at' => $assessment->updated_at,
            ];
        });

        // Get loss totals
        $loss = $report->loss;

        return response()->json([
            'success' => true,
            'message' => 'Detail assessment berhasil diambil',
            'data' => [
                'report' => [
                    'id' => $report->id,
                    'report_title' => $report->report_title,
                    'disaster_type' => $report->disaster_type,
                    'sector_id' => $report->sector_id,
                    'sector_name' => $report->sector->name ?? null,
                    'sub_sector_name' => $report->subSector->name ?? null,
                    'location' => [
                        'sub_district' => $report->subDistrict->name ?? null,
                        'village' => $report->village->name ?? null,
                    ],
                ],
                'indicators' => $indicators,
                'assessments' => $assessments,
                'totals' => [
                    'total_damage_value' => $loss ? $loss->total_damage_value : 0,
                    'total_loss_value' => $loss ? $loss->total_loss_value : 0,
                    'total_value' => $loss ? $loss->total_value : 0,
                    'computed_at' => $loss ? $loss->computed_at : null,
                ],
            ],
        ], 200);
    }

    /**
     * Bulk store/update assessments
     *
     * POST /api/post-disaster-assessments
     *
     * Request format (support multiple indicators, each with multiple sub-indicators):
     * {
     *   "post_disaster_report_id": 1,
     *   "assessments": [
     *     {
     *       "indicator_id": 1,
     *       "sub_indicator_ids": [1, 2, 3],
     *       "measurement_type": "kerusakan",
     *       "is_checked": true,
     *       "component_count": 5,
     *       "damage_weight": 3,
     *       "damage_multiplier": 1000,
     *       "notes": "Retak pada pondasi"
     *     },
     *     {
     *       "indicator_id": 2,
     *       "sub_indicator_ids": [4, 5],
     *       "measurement_type": "kerugian",
     *       "is_checked": true,
     *       "quantity": 10,
     *       "unit_price": 50000,
     *       "duration": 7,
     *       "duration_unit": "hari",
     *       "notes": "Kehilangan produktivitas"
     *     }
     *   ]
     * }
     *
     * @param StorePostDisasterAssessmentRequest $request
     * @return JsonResponse
     */
    public function store(StorePostDisasterAssessmentRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $reportId = $request->post_disaster_report_id;
            $userId = auth()->id();
            $report = PostDisasterReport::findOrFail($reportId);

            $savedAssessments = [];

            // Process assessments data
            $assessmentsData = $request->assessments;

            foreach ($assessmentsData as $assessmentData) {
                // Konversi sub_indicator_ids ke integer array jika ada
                $subIndicatorIds = [];
                if (isset($assessmentData['sub_indicator_ids']) && is_array($assessmentData['sub_indicator_ids'])) {
                    $subIndicatorIds = array_map('intval', $assessmentData['sub_indicator_ids']);
                }

                // UpdateOrCreate berdasarkan report_id dan indicator_id
                $assessment = PostDisasterAssessment::updateOrCreate(
                    [
                        'post_disaster_report_id' => $reportId,
                        'indicator_id' => $assessmentData['indicator_id'],
                    ],
                    [
                        'sub_indicator_ids' => $subIndicatorIds,
                        'measurement_type' => $assessmentData['measurement_type'],
                        'is_checked' => $assessmentData['is_checked'] ?? false,
                        'component_count' => $assessmentData['component_count'] ?? null,
                        'damage_weight' => $assessmentData['damage_weight'] ?? null,
                        'damage_multiplier' => $assessmentData['damage_multiplier'] ?? 1000,
                        'quantity' => $assessmentData['quantity'] ?? null,
                        'unit_price' => $assessmentData['unit_price'] ?? null,
                        'duration' => $assessmentData['duration'] ?? null,
                        'duration_unit' => $assessmentData['duration_unit'] ?? null,
                        'notes' => $assessmentData['notes'] ?? null,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]
                );

                $savedAssessments[] = $assessment->load(['indicator']);
            }

            DB::commit();

            // Load fresh loss data
            $loss = $report->fresh()->loss;

            return response()->json([
                'success' => true,
                'message' => 'Assessment berhasil disimpan',
                'data' => [
                    'assessments' => $savedAssessments,
                    'totals' => [
                        'total_damage_value' => $loss ? $loss->total_damage_value : 0,
                        'total_loss_value' => $loss ? $loss->total_loss_value : 0,
                        'total_value' => $loss ? $loss->total_value : 0,
                        'computed_at' => $loss ? $loss->computed_at : null,
                    ],
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan assessment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update single assessment
     *
     * PUT /api/post-disaster-assessments/{id}
     * Body: {
     *   "is_checked": true,
     *   "component_count": 2,
     *   "damage_weight": 5,
     *   "quantity": 5,
     *   "unit_price": 75000,
     *   "duration": 2,
     *   "duration_unit": "hari",
     *   "notes": "Update catatan"
     * }
     *
     * @param UpdatePostDisasterAssessmentRequest $request
     * @param PostDisasterAssessment $postDisasterAssessment
     * @return JsonResponse
     */
    public function update(UpdatePostDisasterAssessmentRequest $request, PostDisasterAssessment $postDisasterAssessment): JsonResponse
    {
        try {
            $updateData = [
                'is_checked' => $request->is_checked ?? $postDisasterAssessment->is_checked,
                'component_count' => $request->component_count ?? $postDisasterAssessment->component_count,
                'damage_weight' => $request->damage_weight ?? $postDisasterAssessment->damage_weight,
                'damage_multiplier' => $request->damage_multiplier ?? $postDisasterAssessment->damage_multiplier,
                'quantity' => $request->quantity ?? $postDisasterAssessment->quantity,
                'unit_price' => $request->unit_price ?? $postDisasterAssessment->unit_price,
                'duration' => $request->duration ?? $postDisasterAssessment->duration,
                'duration_unit' => $request->duration_unit ?? $postDisasterAssessment->duration_unit,
                'notes' => $request->notes ?? $postDisasterAssessment->notes,
                'updated_by' => auth()->id(),
            ];

            // Handle sub_indicator_ids update
            if ($request->has('sub_indicator_ids')) {
                $subIndicatorIds = [];
                if (is_array($request->sub_indicator_ids)) {
                    $subIndicatorIds = array_map('intval', $request->sub_indicator_ids);
                }
                $updateData['sub_indicator_ids'] = $subIndicatorIds;
            }

            $postDisasterAssessment->update($updateData);

            // Load fresh data
            $postDisasterAssessment->load(['indicator']);
            $loss = $postDisasterAssessment->postDisasterReport->fresh()->loss;

            return response()->json([
                'success' => true,
                'message' => 'Assessment berhasil diupdate',
                'data' => [
                    'assessment' => $postDisasterAssessment,
                    'totals' => [
                        'total_damage_value' => $loss ? $loss->total_damage_value : 0,
                        'total_loss_value' => $loss ? $loss->total_loss_value : 0,
                        'total_value' => $loss ? $loss->total_value : 0,
                        'computed_at' => $loss ? $loss->computed_at : null,
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate assessment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all assessments for a specific report by report_id
     *
     * GET /api/post-disaster-assessments/{reportId}
     *
     * Parameter {reportId} is the post_disaster_report_id (NOT assessment_id)
     * Returns all assessments that belong to the specified report
     *
     * @param int $reportId - The ID of the post disaster report
     * @return JsonResponse
     */
    public function show(int $reportId): JsonResponse
    {
        try {
            // Get report
            $report = PostDisasterReport::with(['sector', 'subSector', 'subDistrict', 'village'])
                ->find($reportId);

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan pasca bencana tidak ditemukan'
                ], 404);
            }

            // Check if report has assessments
            $hasAssessments = $report->assessments()->exists();

            if (!$hasAssessments) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan ini belum memiliki hasil penilaian'
                ], 404);
            }

            // Get ALL assessments for this report
            $assessments = PostDisasterAssessment::with(['indicator.subIndicators'])
                ->where('post_disaster_report_id', $reportId)
                ->get()
                ->map(function ($assessment) {
                    // Get sub-indicators details
                    $subIndicatorsDetails = [];
                    if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
                        $subIndicatorsDetails = $assessment->subIndicators->map(function ($subInd) {
                            return [
                                'id' => $subInd->id,
                                'name' => $subInd->name,
                                'description' => $subInd->description,
                                'default_weight' => $subInd->default_weight,
                                'default_duration_unit' => $subInd->default_duration_unit,
                            ];
                        });
                    }

                    return [
                        'id' => $assessment->id,
                        'indicator_id' => $assessment->indicator_id,
                        'indicator' => [
                            'id' => $assessment->indicator->id,
                            'component' => $assessment->indicator->component,
                            'description' => $assessment->indicator->description,
                            'measurement_type' => $assessment->indicator->measurement_type,
                        ],
                        'sub_indicator_ids' => $assessment->sub_indicator_ids ?? [],
                        'sub_indicators' => $subIndicatorsDetails,
                        'measurement_type' => $assessment->measurement_type,
                        'is_checked' => $assessment->is_checked,
                        'component_count' => $assessment->component_count,
                        'damage_weight' => $assessment->damage_weight,
                        'damage_multiplier' => $assessment->damage_multiplier,
                        'quantity' => $assessment->quantity,
                        'unit_price' => $assessment->unit_price,
                        'duration' => $assessment->duration,
                        'duration_unit' => $assessment->duration_unit,
                        'value' => $assessment->value,
                        'notes' => $assessment->notes,
                        'created_by' => $assessment->created_by,
                        'updated_by' => $assessment->updated_by,
                        'created_at' => $assessment->created_at,
                        'updated_at' => $assessment->updated_at,
                    ];
                });

            // Get loss totals
            $loss = $report->loss;

            $data = [
                'report' => [
                    'id' => $report->id,
                    'report_title' => $report->report_title,
                    'disaster_type' => $report->disaster_type,
                    'sector_name' => $report->sector->name ?? null,
                    'sub_sector_name' => $report->subSector->name ?? null,
                    'location' => [
                        'sub_district' => $report->subDistrict->name ?? null,
                        'village' => $report->village->name ?? null,
                    ],
                ],
                'assessments' => $assessments,
                'totals' => [
                    'total_damage_value' => $loss ? $loss->total_damage_value : 0,
                    'total_loss_value' => $loss ? $loss->total_loss_value : 0,
                    'total_value' => $loss ? $loss->total_value : 0,
                    'computed_at' => $loss ? $loss->computed_at : null,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Detail assessment berhasil diambil',
                'data' => $data,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail assessment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete all assessments for a specific report
     *
     * DELETE /api/post-disaster-assessments/{reportId}
     *
     * Parameter {reportId} is the post_disaster_report_id (NOT assessment_id)
     * This will delete ALL assessments related to the specified report
     * After deletion, the report will appear again in "reports without assessments" list
     *
     * @param int $reportId - The ID of the post disaster report
     * @return JsonResponse
     */
    public function destroy(int $reportId): JsonResponse
    {
        try {
            // Get report
            $report = PostDisasterReport::find($reportId);

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan pasca bencana tidak ditemukan'
                ], 404);
            }

            // Check if report has assessments
            $assessmentsCount = $report->assessments()->count();

            if ($assessmentsCount === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan ini tidak memiliki hasil penilaian untuk dihapus'
                ], 404);
            }

            // Delete ALL assessments for this report
            $report->assessments()->delete();

            // Recalculate losses (should be 0 now)
            $report->recalculateLosses();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$assessmentsCount} hasil penilaian untuk laporan '{$report->report_title}'",
                'data' => [
                    'report_id' => $report->id,
                    'report_title' => $report->report_title,
                    'deleted_assessments_count' => $assessmentsCount,
                    'message' => 'Laporan ini sekarang muncul kembali di daftar laporan yang belum dinilai'
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus hasil penilaian: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get assessment form structure with indicators and sub-indicators
     *
     * GET /api/post-disaster-reports/{id}/assessment-form
     *
     * Response format untuk mobile app:
     * {
     *   "success": true,
     *   "data": {
     *     "report": {...},
     *     "damage_indicators": [
     *       {
     *         "id": 1,
     *         "component": "Pondasi",
     *         "description": "...",
     *         "measurement_type": "kerusakan",
     *         "has_sub_indicators": true,
     *         "sub_indicators": [
     *           {"id": 1, "name": "Retak Ringan", "default_weight": 3},
     *           {"id": 2, "name": "Retak Berat", "default_weight": 7},
     *           {"id": 3, "name": "Roboh", "default_weight": 10}
     *         ]
     *       }
     *     ],
     *     "loss_indicators": [...]
     *   }
     * }
     *
     * @param int $reportId
     * @return JsonResponse
     */
    public function assessmentForm(int $reportId): JsonResponse
    {
        try {
            $report = PostDisasterReport::with('sector')->findOrFail($reportId);

            // Get damage indicators (kerusakan) dengan sub-indicators
            // Filter berdasarkan sector_id dari report
            $damageIndicators = DamageIndicator::with(['subIndicators'])
                ->where('sector_id', $report->sector_id)
                ->where('measurement_type', 'kerusakan')
                ->orderBy('weight', 'desc')
                ->get()
                ->map(function ($indicator) {
                    return [
                        'id' => $indicator->id,
                        'component' => $indicator->component,
                        'description' => $indicator->description,
                        'measurement_type' => $indicator->measurement_type,
                        'has_sub_indicators' => $indicator->has_sub_indicators,
                        'weight' => $indicator->weight,
                        'sub_indicators' => $indicator->subIndicators->map(function ($subIndicator) {
                            return [
                                'id' => $subIndicator->id,
                                'name' => $subIndicator->name,
                                'description' => $subIndicator->description,
                                'default_weight' => $subIndicator->default_weight,
                            ];
                        }),
                    ];
                });

            // Get loss indicators (kerugian) dengan sub-indicators
            // Filter berdasarkan sector_id dari report
            $lossIndicators = DamageIndicator::with(['subIndicators'])
                ->where('sector_id', $report->sector_id)
                ->where('measurement_type', 'kerugian')
                ->orderBy('weight', 'desc')
                ->get()
                ->map(function ($indicator) {
                    return [
                        'id' => $indicator->id,
                        'component' => $indicator->component,
                        'description' => $indicator->description,
                        'measurement_type' => $indicator->measurement_type,
                        'has_sub_indicators' => $indicator->has_sub_indicators,
                        'weight' => $indicator->weight,
                        'sub_indicators' => $indicator->subIndicators->map(function ($subIndicator) {
                            return [
                                'id' => $subIndicator->id,
                                'name' => $subIndicator->name,
                                'description' => $subIndicator->description,
                                'default_duration_unit' => $subIndicator->default_duration_unit,
                            ];
                        }),
                    ];
                });

            // Get existing assessments untuk prefill form
            $existingAssessments = PostDisasterAssessment::where('post_disaster_report_id', $reportId)
                ->with(['indicator'])
                ->get()
                ->map(function ($assessment) {
                    return [
                        'id' => $assessment->id,
                        'indicator_id' => $assessment->indicator_id,
                        'sub_indicator_ids' => $assessment->sub_indicator_ids ?? [],
                        'measurement_type' => $assessment->measurement_type,
                        'is_checked' => $assessment->is_checked,
                        'component_count' => $assessment->component_count,
                        'damage_weight' => $assessment->damage_weight,
                        'damage_multiplier' => $assessment->damage_multiplier,
                        'quantity' => $assessment->quantity,
                        'unit_price' => $assessment->unit_price,
                        'duration' => $assessment->duration,
                        'duration_unit' => $assessment->duration_unit,
                        'value' => $assessment->value,
                        'notes' => $assessment->notes,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Form assessment berhasil diambil',
                'data' => [
                    'report' => [
                        'id' => $report->id,
                        'title' => $report->report_title,
                        'sector_id' => $report->sector_id,
                        'sector_name' => $report->sector->name ?? null,
                    ],
                    'damage_indicators' => $damageIndicators,
                    'loss_indicators' => $lossIndicators,
                    'existing_assessments' => $existingAssessments,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil form assessment: ' . $e->getMessage(),
            ], 500);
        }
    }
}
