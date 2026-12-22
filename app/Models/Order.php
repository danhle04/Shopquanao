<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'promotion_id', 'promotion_code', 'shipping_name', 'shipping_address', 'shipping_phone', 'subtotal', 'shipping_fee', 'discount_amount', 'total_amount', 'delivery_status', 'payment_method', 'payment_status'];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function onlinePayment() { return $this->hasOne(OnlinePayment::class); }
    public function promotion() { return $this->belongsTo(Promotion::class); }
}
