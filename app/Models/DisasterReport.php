<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisasterReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_id',
        'tim_id',
        'disaster_category_id',
        'title',
        'description',
        'latlong',
        'distance',
        'location_name',
        'image',
        'source',
        'status',
    ];

    protected $casts = [
        'distance' => 'int',
        'disaster_category_id' => 'int',
    ];

    // Accessor untuk latitude dari latlong
    public function getLatitudeAttribute()
    {
        if ($this->latlong && str_contains($this->latlong, ',')) {
            $parts = explode(',', $this->latlong);
            return trim($parts[0]);
        }
        return null;
    }

    // Accessor untuk longitude dari latlong
    public function getLongitudeAttribute()
    {
        if ($this->latlong && str_contains($this->latlong, ',')) {
            $parts = explode(',', $this->latlong);
            return isset($parts[1]) ? trim($parts[1]) : null;
        }
        return null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(DisasterCategory::class, 'disaster_category_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function tim()
    {
        return $this->belongsTo(User::class, 'tim_id');
    }

    public function fieldAssignments()
    {
        return $this->hasMany(FieldAssignment::class, 'report_id');
    }

    public function disasterIdentifications()
    {
        return $this->hasMany(DisasterIdentification::class, 'disaster_report_id');
    }

    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius Bumi dalam kilometer

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c); // Jarak dalam kilometer
    }

    public function getAssignedTeamMembers()
    {
        $teamMembers = [];

        foreach ($this->fieldAssignments as $assignment) {
            $members = $assignment->getTeamMembersAttribute();
            $teamMembers = array_merge($teamMembers, $members);
        }

        return array_unique($teamMembers);
    }
}
