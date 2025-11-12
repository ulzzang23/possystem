<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'unit_id',
        'conversion_factor',
        'purchase_price',
        'cost_price',
        'price_before_discount',
        'is_base',
        'note',
    ];

    protected $casts = [
        'conversion_factor' => 'decimal:6',
        'purchase_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'price_before_discount' => 'decimal:2',
        'is_base' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
