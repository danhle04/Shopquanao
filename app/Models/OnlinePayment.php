<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlinePayment extends Model
{
    protected $fillable = [
        'order_id',
        'transaction_id',
        'gateway_response_code',
        'gateway_transaction_status',
        'payment_status',
        'amount',
    ];

    protected $casts = ['amount' => 'decimal:2'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
