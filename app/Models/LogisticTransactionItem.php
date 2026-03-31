<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogisticTransactionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'logistic_transaction_id',
        'logistics_item_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Relationships
    public function transaction()
    {
        return $this->belongsTo(LogisticTransaction::class, 'logistic_transaction_id');
    }

    public function logisticsItem()
    {
        return $this->belongsTo(LogisticsItem::class, 'logistics_item_id');
    }
}
