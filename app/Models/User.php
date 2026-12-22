<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['email', 'password', 'role', 'name', 'gender', 'age', 'birth_date', 'phone_number', 'address', 'is_active', 'email_verified_at', 'referral_code', 'referred_by_user_id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function promotions() { return $this->hasMany(Promotion::class, 'assigned_user_id'); }
    public function referrer() { return $this->belongsTo(User::class, 'referred_by_user_id'); }
    public function referredUsers() { return $this->hasMany(User::class, 'referred_by_user_id'); }
}
