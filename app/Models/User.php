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
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Auto-load wallet when fetching user
    protected $with = ['wallet'];

    /**
     * Get the user's full name
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the wallet tied to the user
     */
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * Get the user's KYC verification
     */
    public function kycVerification()
    {
        return $this->hasOne(KycVerification::class);
    }

    /**
     * Get the admin who last updated this user
     */
    public function updatedBy()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    /**
     * Automatically create a wallet when user is created
     */
    protected static function booted()
    {
        static::created(function ($user) {
            if (!$user->wallet) {
                $user->wallet()->create([
                    'wallet_address' => 'WALLET'.strtoupper(uniqid()),
                    'currency' => 'USD',
                    'balance' => 0,
                    'is_active' => true,
                ]);
            }
        });
    }
}
