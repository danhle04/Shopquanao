<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductSize extends Model
{
    use HasFactory;
    protected $fillable = ['product_id', 'name', 'extra_price', 'stock_quantity', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function product() { return $this->belongsTo(Product::class); }
    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
