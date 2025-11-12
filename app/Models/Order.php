<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_date',
        'order_number',
        'customer_id',
        'cash_id',
        'total_cost_before',
        'percent_discount',
        'amount_discount',
        'input_payment',
        'return_payment',
        'total_cost',
        'status',
        'image',
        'description',
        'type_payment',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'total_cost_before' => 'decimal:2',
        'percent_discount' => 'decimal:2',
        'amount_discount' => 'decimal:2',
        'input_payment' => 'decimal:2',
        'return_payment' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cash()
    {
        return $this->belongsTo(Cash::class, 'cash_id');
    }
}
