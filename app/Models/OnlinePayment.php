<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlinePayment extends Model
{
    protected $fillable = [
        'order_id',
        'transaction_id',
        'payment_status',
        'amount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
