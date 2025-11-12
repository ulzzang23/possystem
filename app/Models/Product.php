<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'barcode',
        'name',
        'slug',
        'category_id',
        'description',
        'image',
        'status_active',
        'status_discount',
        'status_display',
        'note',
        'position',
        'reminder',
        'link',
        'expire_date',
        'sold',
        'base_unit_id',
        'base_stock',
    ];

    protected $casts = [
        'status_active' => 'boolean',
        'status_discount' => 'boolean',
        'status_display' => 'boolean',
        'expire_date' => 'date',
        'base_stock' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }
}
