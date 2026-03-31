<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogisticsItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'unit',
        'initial_stock',
        'current_stock',
        'min_stock',
        'expired_date',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'initial_stock' => 'integer',
        'current_stock' => 'integer',
        'min_stock' => 'integer',
        'expired_date' => 'date',
    ];

    // Relationships
    public function transactions()
    {
        return $this->hasMany(LogisticTransaction::class, 'logistics_item_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Helper methods
    public function isExpired()
    {
        if (!$this->expired_date) {
            return false;
        }
        return $this->expired_date < now();
    }

    public function isExpiringSoon($days = 30)
    {
        if (!$this->expired_date) {
            return false;
        }
        return $this->expired_date <= now()->addDays($days) && $this->expired_date > now();
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->min_stock;
    }
}
