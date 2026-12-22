<?php

namespace App\Support;

use App\Models\Promotion;
use App\Models\User;
use Illuminate\Support\Str;

class FreeShippingReward
{
    public static function issue(User $user, string $prefix, ?string $deduplicationKey = null): Promotion
    {
        if ($deduplicationKey !== null) {
            $code = strtoupper($prefix . '-' . $user->id . '-' . $deduplicationKey);
            return Promotion::firstOrCreate(
                ['code' => $code],
                self::attributesFor($user),
            );
        }

        do {
            $code = strtoupper($prefix . '-' . Str::random(8));
        } while (Promotion::where('code', $code)->exists());

        return Promotion::create(array_merge(['code' => $code], self::attributesFor($user)));
    }

    private static function attributesFor(User $user): array
    {
        return [
            'discount_type' => 'shipping',
            'discount_value' => 0,
            'minimum_order_amount' => 0,
            'usage_limit' => 1,
            'used_count' => 0,
            'starts_at' => now(),
            'ends_at' => now()->addDays(90),
            'is_active' => true,
            'assigned_user_id' => $user->id,
        ];
    }
}
