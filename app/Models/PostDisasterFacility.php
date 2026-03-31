<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostDisasterFacility extends Model
{
    use HasFactory;

    protected $fillable = [
        'subsector_id',
        'name',
        'description',
    ];

    // Relationships
    public function subsector()
    {
        return $this->belongsTo(PostDisasterSubsector::class, 'subsector_id');
    }

    public function infrastructures()
    {
        return $this->hasMany(PostDisasterInfrastructure::class, 'facility_id');
    }

    public function postDisasterReports()
    {
        return $this->hasMany(PostDisasterReport::class, 'facility_id');
    }
}
