<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model DamageIndicator
 *
 * Menyimpan template indikator kerusakan berdasarkan standar BNPB No. 5 Tahun 2017
 * Digunakan sebagai checklist untuk penilaian kerusakan pasca bencana
 */
class DamageIndicator extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector_id',
        'subsector_id',
        'facility_id',
        'infrastructure_id',
        'component',
        'description',
        'measurement_type',
        'has_sub_indicators',
        'weight',
        'unit',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'measurement_type' => 'string', // enum: kerusakan, kerugian
        'has_sub_indicators' => 'boolean',
        'weight' => 'integer',
    ];

    /**
     * Relasi ke PostDisasterSector
     * Setiap indikator terkait dengan satu sektor
     */
    public function sector()
    {
        return $this->belongsTo(PostDisasterSector::class, 'sector_id');
    }

    /**
     * Relasi ke PostDisasterSubsector
     * Indikator bisa terkait dengan subsektor tertentu (opsional)
     */
    public function subsector()
    {
        return $this->belongsTo(PostDisasterSubsector::class, 'subsector_id');
    }

    /**
     * Relasi ke PostDisasterFacility
     * Indikator bisa terkait dengan fasilitas/sarana tertentu (opsional)
     */
    public function facility()
    {
        return $this->belongsTo(PostDisasterFacility::class, 'facility_id');
    }

    /**
     * Relasi ke PostDisasterInfrastructure
     * Indikator bisa terkait dengan infrastruktur/prasarana tertentu (opsional)
     */
    public function infrastructure()
    {
        return $this->belongsTo(PostDisasterInfrastructure::class, 'infrastructure_id');
    }

    /**
     * Relasi ke DamageSubIndicator
     * Satu indikator bisa memiliki banyak sub-indikator
     */
    public function subIndicators()
    {
        return $this->hasMany(DamageSubIndicator::class, 'indicator_id');
    }

    /**
     * Relasi ke PostDisasterDamageDetail
     * Satu indikator bisa digunakan di banyak checklist detail kerusakan
     */
    public function damageDetails()
    {
        return $this->hasMany(PostDisasterDamageDetail::class, 'damage_indicator_id');
    }

    /**
     * Relasi ke PostDisasterAssessment
     * Satu indikator bisa digunakan di banyak assessment (checklist kerusakan/kerugian)
     */
    public function assessments()
    {
        return $this->hasMany(PostDisasterAssessment::class, 'indicator_id');
    }

    /**
     * Relasi ke User (creator)
     * User yang membuat indikator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User (updater)
     * User yang terakhir mengupdate indikator
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope untuk filter berdasarkan sektor
     */
    public function scopeBySector($query, $sectorId)
    {
        return $query->where('sector_id', $sectorId);
    }

    /**
     * Scope untuk filter berdasarkan subsektor
     */
    public function scopeBySubsector($query, $subsectorId)
    {
        return $query->where('subsector_id', $subsectorId);
    }

    /**
     * Scope untuk filter berdasarkan measurement_type (kerusakan/kerugian)
     */
    public function scopeByMeasurementType($query, $measurementType)
    {
        return $query->where('measurement_type', $measurementType);
    }

    /**
     * Accessor untuk nama lengkap indikator
     */
    public function getFullNameAttribute()
    {
        $parts = [$this->sector->name ?? ''];

        if ($this->subsector) {
            $parts[] = $this->subsector->name;
        }

        if ($this->facility) {
            $parts[] = $this->facility->name;
        }

        if ($this->infrastructure) {
            $parts[] = $this->infrastructure->name;
        }

        $parts[] = $this->component;

        return implode(' > ', array_filter($parts));
    }
}
