<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id', 'id');
    }

    public function product_unit()
    {
        return $this->belongsTo(ProductUnit::class);
    }

    public static function generateCode()
    {
        // ambil code terakhir
        $last = self::orderBy('id', 'desc')->first();

        // jika belum ada, mulai dari 0001
        $number = $last ? intval(substr($last->code, -4)) + 1 : 1;

        // hasil: PRD-0001, PRD-0002, dst
        return 'PRD-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function tier_prices()
    {
        return $this->hasMany(ProductTierPrice::class);
    }
    
    public function productStocks()
    {
        return $this->hasOne(ProductStock::class);
    }
}
