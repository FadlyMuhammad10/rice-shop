<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMutation extends Model
{
    use HasFactory;

    public const TYPE_ADJUSTMENT = 'adjustment';
    public const TYPE_SALE       = 'sale';
    public const TYPE_PURCHASE   = 'purchase';
    public const TYPE_TRANSFER   = 'transfer';

    public const TYPES = [
        self::TYPE_ADJUSTMENT,
        self::TYPE_SALE,
        self::TYPE_PURCHASE,
        self::TYPE_TRANSFER,
    ];

    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
