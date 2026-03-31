<?php

namespace App\Observers;

use App\Models\PostDisasterAssessment;

/**
 * Observer untuk PostDisasterAssessment
 *
 * Secara otomatis menghitung ulang total kerusakan dan kerugian
 * setiap kali ada perubahan pada assessment
 */
class PostDisasterAssessmentObserver
{
    /**
     * Handle the PostDisasterAssessment "creating" event.
     * Hitung nilai otomatis sebelum menyimpan
     */
    public function creating(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->calculateValue($postDisasterAssessment);
    }

    /**
     * Handle the PostDisasterAssessment "updating" event.
     * Hitung ulang nilai otomatis sebelum update
     */
    public function updating(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->calculateValue($postDisasterAssessment);
    }

    /**
     * Handle the PostDisasterAssessment "created" event.
     * Trigger recalculate saat assessment baru dibuat
     */
    public function created(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->recalculateReportLosses($postDisasterAssessment);
    }

    /**
     * Handle the PostDisasterAssessment "updated" event.
     * Trigger recalculate saat assessment diupdate
     */
    public function updated(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->recalculateReportLosses($postDisasterAssessment);
    }

    /**
     * Handle the PostDisasterAssessment "deleted" event.
     * Trigger recalculate saat assessment dihapus (soft delete)
     */
    public function deleted(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->recalculateReportLosses($postDisasterAssessment);
    }

    /**
     * Handle the PostDisasterAssessment "restored" event.
     * Trigger recalculate saat assessment di-restore
     */
    public function restored(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->recalculateReportLosses($postDisasterAssessment);
    }

    /**
     * Handle the PostDisasterAssessment "force deleted" event.
     * Trigger recalculate saat assessment dihapus permanen
     */
    public function forceDeleted(PostDisasterAssessment $postDisasterAssessment): void
    {
        $this->recalculateReportLosses($postDisasterAssessment);
    }

    /**
     * Helper method untuk menghitung nilai assessment otomatis
     */
    protected function calculateValue(PostDisasterAssessment $postDisasterAssessment): void
    {
        // Hanya hitung jika is_checked = true
        if (!$postDisasterAssessment->is_checked) {
            $postDisasterAssessment->value = 0;
            return;
        }

        // Hitung berdasarkan measurement_type
        if ($postDisasterAssessment->measurement_type === 'kerusakan') {
            // Untuk kerusakan: value = component_count * damage_weight * damage_multiplier
            $componentCount = $postDisasterAssessment->component_count ?? 0;
            $damageWeight = $postDisasterAssessment->damage_weight ?? 0;
            $damageMultiplier = $postDisasterAssessment->damage_multiplier ?? 1000; // Default 1000

            $postDisasterAssessment->value = $componentCount * $damageWeight * $damageMultiplier;
        } elseif ($postDisasterAssessment->measurement_type === 'kerugian') {
            // Untuk kerugian: value = quantity * unit_price * duration
            $quantity = $postDisasterAssessment->quantity ?? 0;
            $unitPrice = $postDisasterAssessment->unit_price ?? 0;
            $duration = $postDisasterAssessment->duration ?? 1;

            $postDisasterAssessment->value = $quantity * $unitPrice * $duration;
        }
    }

    /**
     * Helper method untuk trigger recalculate losses pada report terkait
     */
    protected function recalculateReportLosses(PostDisasterAssessment $postDisasterAssessment): void
    {
        // Load report jika belum loaded
        if ($postDisasterAssessment->postDisasterReport) {
            $postDisasterAssessment->postDisasterReport->recalculateLosses();
        }
    }
}
