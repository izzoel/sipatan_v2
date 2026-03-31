<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model PostDisasterAssessment
 *
 * Menyimpan hasil checklist penilaian kerusakan dan kerugian dari laporan pasca bencana
 * Merupakan hasil pengisian form checklist oleh tim lapangan atau admin
 */
class PostDisasterAssessment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        // === RELASI & IDENTIFIKASI ===
        'post_disaster_report_id',  // ID Laporan Pasca Bencana yang dinilai
        'indicator_id',              // ID Indikator Kerusakan/Kerugian yang dipilih (misal: Pondasi, Dinding, dll)
        'sub_indicator_ids',         // Array ID Sub-Indikator yang dipilih (misal: [Retak Ringan, Retak Sedang]) - Format: JSON array

        // === TIPE & STATUS ===
        'measurement_type',          // Tipe penilaian: 'kerusakan' atau 'kerugian'
        'is_checked',                // Status checklist: apakah indikator ini ditemukan/terpenuhi di lapangan (true/false)

        // === FIELDS UNTUK KERUSAKAN (measurement_type = 'kerusakan') ===
        'component_count',           // Jumlah komponen yang rusak (misal: 5 unit pondasi)
        'damage_weight',             // Bobot tingkat kerusakan dalam persen (0-100) - misal: 30% untuk kerusakan ringan
        'damage_multiplier',         // Pengali nilai untuk menghitung total kerusakan (default: 1000) - misal: Rp 50.000 per m²

        // === FIELDS UNTUK KERUGIAN (measurement_type = 'kerugian') ===
        'quantity',                  // Jumlah/kuantitas item kerugian (misal: 10 orang kehilangan pekerjaan)
        'unit_price',                // Harga satuan kerugian dalam Rupiah (misal: Rp 100.000 per hari)
        'duration',                  // Durasi kerugian (misal: 30 untuk 30 hari)
        'duration_unit',             // Satuan durasi: 'hari', 'bulan', atau 'tahun'

        // === HASIL PERHITUNGAN ===
        'value',                     // Nilai total kerusakan/kerugian dalam Rupiah (hasil kalkulasi otomatis dari Observer)

        // === METADATA ===
        'notes',                     // Catatan tambahan dari petugas lapangan
        'created_by',                // ID User yang membuat assessment ini
        'updated_by',                // ID User yang terakhir mengupdate assessment ini
    ];

    protected $casts = [
        'sub_indicator_ids' => 'array', // Cast to array (JSON)
        'is_checked' => 'boolean',
        'component_count' => 'integer',
        'damage_weight' => 'decimal:2',
        'damage_multiplier' => 'decimal:2',
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'duration' => 'decimal:2',
        'value' => 'decimal:2',
    ];

    /**
     * Relasi ke PostDisasterReport
     */
    public function postDisasterReport()
    {
        return $this->belongsTo(PostDisasterReport::class, 'post_disaster_report_id');
    }

    /**
     * Relasi ke DamageIndicator
     */
    public function indicator()
    {
        return $this->belongsTo(DamageIndicator::class, 'indicator_id');
    }

    /**
     * Get sub-indicators as collection
     * Since sub_indicator_ids is stored as JSON array
     */
    public function getSubIndicatorsAttribute()
    {
        if (!$this->sub_indicator_ids || !is_array($this->sub_indicator_ids)) {
            return collect([]);
        }

        return DamageSubIndicator::whereIn('id', $this->sub_indicator_ids)->get();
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
     * Scope untuk filter berdasarkan report
     */
    public function scopeByReport($query, $reportId)
    {
        return $query->where('post_disaster_report_id', $reportId);
    }

    /**
     * Scope untuk filter berdasarkan measurement_type (kerusakan/kerugian)
     */
    public function scopeByMeasurementType($query, $measurementType)
    {
        return $query->where('measurement_type', $measurementType);
    }

    /**
     * Scope untuk filter yang tercentang saja
     */
    public function scopeCheckedOnly($query)
    {
        return $query->where('is_checked', true);
    }
}
