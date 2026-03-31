<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisasterNews extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'disaster_date',
        'disaster_location',
        'sub_description',
        'description',
        'news_source',
        'image',
    ];
}
