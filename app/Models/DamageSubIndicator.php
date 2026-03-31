<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model DamageSubIndicator
 *
 * Menyimpan sub-indikator dari indikator kerusakan/kerugian
 * Contoh: Retak, Roboh, Hancur (untuk kerusakan)
 *         Sewa Alat, Tenaga Kerja (untuk kerugian)
 */
class DamageSubIndicator extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'indicator_id',
        'name',
        'description',
        'default_weight',
        'default_duration_unit',
    ];

    protected $casts = [
        'default_weight' => 'decimal:2',
    ];

    /**
     * Relasi ke DamageIndicator (parent)
     */
    public function indicator()
    {
        return $this->belongsTo(DamageIndicator::class, 'indicator_id');
    }

    /**
     * Relasi ke PostDisasterAssessment
     * Satu sub-indikator bisa digunakan di banyak assessment
     */
    public function assessments()
    {
        return $this->hasMany(PostDisasterAssessment::class, 'sub_indicator_id');
    }

    /**
     * Scope untuk filter berdasarkan indicator
     */
    public function scopeByIndicator($query, $indicatorId)
    {
        return $query->where('indicator_id', $indicatorId);
    }

    /**
     * Accessor untuk full name dengan parent
     */
    public function getFullNameAttribute()
    {
        return $this->indicator->component . ' - ' . $this->name;
    }
}
