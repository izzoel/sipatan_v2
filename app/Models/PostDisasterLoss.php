<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model PostDisasterLoss
 *
 * Menyimpan totalisasi nilai kerusakan dan kerugian per laporan
 * Untuk performa dan reporting, auto-update oleh observer
 */
class PostDisasterLoss extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_disaster_report_id',
        'total_damage_value',
        'total_loss_value',
        'computed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'total_damage_value' => 'decimal:2',
        'total_loss_value' => 'decimal:2',
        'computed_at' => 'datetime',
    ];

    /**
     * Relasi ke PostDisasterReport (one-to-one)
     */
    public function postDisasterReport()
    {
        return $this->belongsTo(PostDisasterReport::class, 'post_disaster_report_id');
    }

    /**
     * Relasi ke User (creator)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User (updater)
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Accessor untuk total keseluruhan (kerusakan + kerugian)
     */
    public function getTotalValueAttribute()
    {
        return $this->total_damage_value + $this->total_loss_value;
    }
}
