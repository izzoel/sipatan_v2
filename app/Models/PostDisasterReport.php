<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostDisasterReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'report_title',
        'disaster_report_id',
        'disaster_category_id',
        'sector_id',
        'subsector_id',
        'facility_id',
        'infrastructure_id',
        'subdistrict_id',
        'village_id',
        'authority',
        'owner_name',
        'owner_nik',
        'owner_kk',
        'estimated_content_value',
        'officer_name',
        'damage_level',
        'unit',
        'average_size',
        'unit_price',
        'estimated_damage',
        'estimated_loss',
        'total_estimated',
        'notes',
        'images',
        'latitude',
        'longitude',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'images' => 'array',
        'estimated_content_value' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'estimated_damage' => 'decimal:2',
        'estimated_loss' => 'decimal:2',
        'total_estimated' => 'decimal:2',
    ];

    // Relationships
    public function disasterReport()
    {
        return $this->belongsTo(DisasterReport::class, 'disaster_report_id');
    }

    public function disasterCategory()
    {
        return $this->belongsTo(DisasterCategory::class, 'disaster_category_id');
    }

    public function sector()
    {
        return $this->belongsTo(PostDisasterSector::class, 'sector_id');
    }

    public function subsector()
    {
        return $this->belongsTo(PostDisasterSubsector::class, 'subsector_id');
    }

    public function facility()
    {
        return $this->belongsTo(PostDisasterFacility::class, 'facility_id');
    }

    public function infrastructure()
    {
        return $this->belongsTo(PostDisasterInfrastructure::class, 'infrastructure_id');
    }

    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class, 'subdistrict_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function logisticTransactions()
    {
        return $this->morphMany(LogisticTransaction::class, 'reference');
    }

    /**
     * Relasi ke PostDisasterDamageDetail
     * Satu laporan bisa memiliki banyak detail kerusakan (checklist)
     */
    public function damageDetails()
    {
        return $this->hasMany(PostDisasterDamageDetail::class, 'post_disaster_report_id');
    }

    /**
     * Accessor untuk total nilai kerusakan dari checklist
     */
    public function getTotalDamageFromChecklistAttribute()
    {
        return $this->damageDetails()->sum('total_damage_value');
    }

    /**
     * Relasi ke PostDisasterAssessment
     * Satu laporan bisa memiliki banyak assessment (checklist baru)
     */
    public function assessments()
    {
        return $this->hasMany(PostDisasterAssessment::class, 'post_disaster_report_id');
    }

    /**
     * Relasi ke PostDisasterLoss (one-to-one)
     * Menyimpan total kerusakan dan kerugian
     */
    public function loss()
    {
        return $this->hasOne(PostDisasterLoss::class, 'post_disaster_report_id');
    }

    /**
     * Get total nilai kerusakan dari assessments yang tercentang
     */
    public function getTotalDamageValue()
    {
        return $this->assessments()
            ->where('measurement_type', 'kerusakan')
            ->where('is_checked', true)
            ->sum('value') ?? 0;
    }

    /**
     * Get total nilai kerugian dari assessments yang tercentang
     */
    public function getTotalLossValue()
    {
        return $this->assessments()
            ->where('measurement_type', 'kerugian')
            ->where('is_checked', true)
            ->sum('value') ?? 0;
    }

    /**
     * Recalculate and update total losses
     * Dipanggil oleh observer saat ada perubahan assessment
     */
    public function recalculateLosses()
    {
        $totalDamage = $this->getTotalDamageValue();
        $totalLoss = $this->getTotalLossValue();

        // Update or create loss record
        $this->loss()->updateOrCreate(
            ['post_disaster_report_id' => $this->id],
            [
                'total_damage_value' => $totalDamage,
                'total_loss_value' => $totalLoss,
                'computed_at' => now(),
                'updated_by' => auth()->id(),
            ]
        );

        // Update kolom existing di post_disaster_reports jika ada
        $this->update([
            'estimated_damage' => $totalDamage,
            'estimated_loss' => $totalLoss,
            'total_estimated' => $totalDamage + $totalLoss,
        ]);

        return $this;
    }
}
