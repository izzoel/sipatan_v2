<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisasterVictim extends Model
{
    use HasFactory;

    protected $fillable = [
        'disaster_identification_id',
        'nomor_kk',
        'jumlah_jiwa',
        'nama_kepala_keluarga',
        'alamat',
        'no_hp',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_jiwa' => 'integer',
    ];

    // Relationship with DisasterIdentification
    public function disasterIdentification()
    {
        return $this->belongsTo(DisasterIdentification::class);
    }
}
