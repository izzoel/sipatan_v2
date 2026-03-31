<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostDisasterSector extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'created_by',
        'updated_by',
    ];

    // Relationships
    public function subsectors()
    {
        return $this->hasMany(PostDisasterSubsector::class, 'sector_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function postDisasterReports()
    {
        return $this->hasMany(PostDisasterReport::class, 'sector_id');
    }
}
