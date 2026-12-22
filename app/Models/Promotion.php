<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'code', 'discount_type', 'discount_value', 'minimum_order_amount',
        'maximum_discount_amount', 'usage_limit', 'used_count', 'starts_at', 'ends_at', 'is_active',
        'assigned_user_id',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'minimum_order_amount' => 'decimal:2',
        'maximum_discount_amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function orders() { return $this->hasMany(Order::class); }
    public function assignedUser() { return $this->belongsTo(User::class, 'assigned_user_id'); }

    public function isAvailableFor(float $subtotal): bool
    {
        $now = now();
        return $this->is_active
            && (!$this->starts_at || $this->starts_at->lte($now))
            && (!$this->ends_at || $this->ends_at->gte($now))
            && (!$this->usage_limit || $this->used_count < $this->usage_limit)
            && $subtotal >= (float) $this->minimum_order_amount;
    }

    public function discountFor(float $subtotal, float $shippingFee = 0): float
    {
        if ($this->discount_type === 'shipping') {
            return max(0, round($shippingFee));
        }

        if ($this->discount_type === 'percent') {
            $discount = $subtotal * (float) $this->discount_value / 100;
            if ($this->maximum_discount_amount !== null) {
                $discount = min($discount, (float) $this->maximum_discount_amount);
            }
        } else {
            $discount = (float) $this->discount_value;
        }

        return min($subtotal, max(0, round($discount)));
    }
}
