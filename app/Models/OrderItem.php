<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_size_id',
        'quantity',
        'price',
    ];

    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productSize()
    {
        return $this->belongsTo(ProductSize::class);
    }
}
