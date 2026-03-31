<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model PostDisasterDamageDetail
 *
 * Menyimpan hasil checklist kerusakan aktual dari tim lapangan
 * berdasarkan indikator yang tersedia di DamageIndicator
 */
class PostDisasterDamageDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_disaster_report_id',
        'damage_indicator_id',
        'damage_level',
        'unit_price',
        'total_damage_value',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'damage_level' => 'string', // enum: ringan, sedang, berat
        'unit_price' => 'decimal:2',
        'total_damage_value' => 'decimal:2',
    ];

    /**
     * Relasi ke PostDisasterReport
     * Setiap detail kerusakan terkait dengan satu laporan pasca bencana
     */
    public function postDisasterReport()
    {
        return $this->belongsTo(PostDisasterReport::class, 'post_disaster_report_id');
    }

    /**
     * Relasi ke DamageIndicator
     * Setiap detail kerusakan mengacu pada satu indikator template
     */
    public function damageIndicator()
    {
        return $this->belongsTo(DamageIndicator::class, 'damage_indicator_id');
    }

    /**
     * Relasi ke User (creator)
     * User yang membuat checklist
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User (updater)
     * User yang terakhir mengupdate checklist
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope untuk filter berdasarkan laporan
     */
    public function scopeByReport($query, $reportId)
    {
        return $query->where('post_disaster_report_id', $reportId);
    }

    /**
     * Scope untuk filter berdasarkan tingkat kerusakan
     */
    public function scopeByDamageLevel($query, $level)
    {
        return $query->where('damage_level', $level);
    }

    /**
     * Scope untuk mengurutkan berdasarkan nilai kerusakan tertinggi
     */
    public function scopeHighestDamage($query)
    {
        return $query->orderBy('total_damage_value', 'desc');
    }

    /**
     * Accessor untuk badge warna berdasarkan tingkat kerusakan
     */
    public function getDamageLevelColorAttribute()
    {
        return match ($this->damage_level) {
            'ringan' => 'success',
            'sedang' => 'warning',
            'berat' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Accessor untuk label tingkat kerusakan dalam bahasa Indonesia
     */
    public function getDamageLevelLabelAttribute()
    {
        return match ($this->damage_level) {
            'ringan' => 'Ringan',
            'sedang' => 'Sedang',
            'berat' => 'Berat',
            default => ucfirst($this->damage_level),
        };
    }

    /**
     * Mutator untuk menghitung total damage value otomatis jika tidak diisi
     * Bisa di-customize sesuai dengan business logic
     */
    protected static function booted()
    {
        static::saving(function ($detail) {
            // Auto-calculate total_damage_value jika tidak ada
            // (contoh sederhana, bisa disesuaikan dengan rumus BNPB)
            if (!$detail->total_damage_value && $detail->unit_price) {
                $multiplier = match ($detail->damage_level) {
                    'ringan' => 0.3,
                    'sedang' => 0.6,
                    'berat' => 1.0,
                    default => 0.5,
                };
                $detail->total_damage_value = $detail->unit_price * $multiplier;
            }
        });
    }
}
