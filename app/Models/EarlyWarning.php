<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EarlyWarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'disaster_category_id',
        'subdistrict_id',
        'affected_locations',
        'disaster_forecast_date',
        'description'
    ];

    protected $casts = [
        'subdistrict_id' => 'array',
        'affected_locations' => 'array',
        'disaster_forecast_date' => 'date',
    ];

    public function disasterCategory()
    {
        return $this->belongsTo(DisasterCategory::class);
    }

    public function subdistricts()
    {
        return $this->belongsToMany(Subdistrict::class, 'early_warning_subdistrict', 'early_warning_id', 'subdistrict_id');
    }

    public function getSubdistrictIdsAttribute()
    {
        return $this->subdistricts()->pluck('id')->toArray();
    }
}
