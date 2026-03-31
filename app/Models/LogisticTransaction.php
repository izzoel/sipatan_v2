<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogisticTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'reference_type',
        'reference_id',
        'note',
        'proof_images',
        'created_by',
        'foto_ktp',
        'nik',
        'alamat_lengkap',
        'no_hp',
    ];

    protected $casts = [
        'proof_images' => 'array',
    ];

    // Relationships
    public function items()
    {
        return $this->hasMany(LogisticTransactionItem::class, 'logistic_transaction_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Polymorphic relationship to reference
    public function reference()
    {
        return $this->morphTo();
    }

    // Accessor to get total price from items
    public function getTotalAmountAttribute()
    {
        return $this->items()->sum('total_price');
    }

    // Accessor to get total items count
    public function getTotalItemsCountAttribute()
    {
        return $this->items()->count();
    }

    // Boot method to handle stock updates
    protected static function boot()
    {
        parent::boot();

        static::created(function ($transaction) {
            // This will be handled in the controller with DB transaction
            // to ensure proper locking
        });
    }
}
