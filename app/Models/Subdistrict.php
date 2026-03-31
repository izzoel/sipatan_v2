<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subdistrict extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function villages()
    {
        return $this->hasMany(Village::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function earlyWarnings()
    {
        return $this->belongsToMany(EarlyWarning::class, 'early_warning_subdistrict');
    }
}
