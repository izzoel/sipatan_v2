<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostDisasterInfrastructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'name',
        'description',
    ];

    // Relationships
    public function facility()
    {
        return $this->belongsTo(PostDisasterFacility::class, 'facility_id');
    }

    public function postDisasterReports()
    {
        return $this->hasMany(PostDisasterReport::class, 'infrastructure_id');
    }
}
