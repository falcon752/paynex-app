<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'company_name',
        'password',
        'status',
        'admin_notes',
        'updated_by',
        'bridge_customer_id',
        'kyc_link_id',
        'user_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Don't auto-load wallet since there are now multiple
    // protected $with = ['wallet'];

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function walletByCurrency(string $currency): ?Wallet
    {
        return $this->wallets()->where('currency', $currency)->first();
    }
    public function kycVerification()
    {
        return $this->hasOne(KycVerification::class)->latestOfMany();
    }

    public function updatedBy()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    /**
     * Automatically create USD and USDC wallets when user is created
     */
    protected static function booted()
    {
        static::created(function ($user) {
            $currencies = ['USD', 'USDC'];

            foreach ($currencies as $currency) {
                $user->wallets()->create([
                    'wallet_address' => 'PAYNEX'.strtoupper(uniqid()),
                    'currency' => $currency,
                    'balance' => 0,
                    'is_active' => true,
                ]);
            }
        });
    }
}
