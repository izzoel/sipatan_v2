<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisasterCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
    ];

    public function earlyWarning()
    {
        return $this->hasMany(EarlyWarning::class);
    }

    public function earlyWarnings()
    {
        return $this->hasMany(EarlyWarning::class);
    }

    public function reports()
    {
        return $this->hasMany(DisasterReport::class, 'disaster_category_id');
    }

    public function disasterReports()
    {
        return $this->hasMany(DisasterReport::class, 'disaster_category_id');
    }
}
