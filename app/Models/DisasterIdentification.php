<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DisasterIdentification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'disaster_report_id',
        'disaster_category_id',
        'date',
        'time',
        'location_name',
        'latitude',
        'longitude',
        'cause',
        'chronology',
        'damages',
        'losses',
        'actions_taken',
        'urgent_needs',
        'attachments',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
        'damages' => 'array',
        'attachments' => 'array',
        'losses' => 'decimal:2',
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relationship with victims (detail korban per KK)
    public function disasterVictims()
    {
        return $this->hasMany(DisasterVictim::class);
    }
}
