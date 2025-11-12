<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_date',
        'purchase_number',
        'supplier_id',
        'cash_id',
        'total_cost',
        'status',
        'image',
        'description',
        'type_payment',
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
        'total_cost' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function cash()
    {
        return $this->belongsTo(Cash::class, 'cash_id');
    }
}
