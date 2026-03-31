<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostDisasterSubsector extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector_id',
        'name',
        'description',
        'created_by',
    ];

    // Relationships
    public function sector()
    {
        return $this->belongsTo(PostDisasterSector::class, 'sector_id');
    }

    public function facilities()
    {
        return $this->hasMany(PostDisasterFacility::class, 'subsector_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function postDisasterReports()
    {
        return $this->hasMany(PostDisasterReport::class, 'subsector_id');
    }
}
