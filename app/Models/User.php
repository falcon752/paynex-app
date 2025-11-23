<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;
use Illuminate\Support\Str;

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

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function blockchainWallets()
    {
        return $this->hasMany(BlockchainWallet::class);
    }

    public function walletBalances()
    {
        return $this->hasManyThrough(WalletBalance::class, BlockchainWallet::class, 'user_id', 'blockchain_wallet_id');
    }

    public function walletByCurrency(string $currency): ?WalletBalance
    {
        return $this->walletBalances()->where('asset', $currency)->first();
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
     * Automatically create blockchain wallet + USD/USDC balances
     */
    protected static function booted()
    {
        // static::created(function ($user) {
        //     $currencies = ['USD', 'USDC'];

        //     // Create blockchain wallet
        //     $blockchainWallet = $user->blockchainWallets()->create([
        //         'bridge_wallet_id' => 'wallet_' . strtoupper(Str::random(8)), // temp, replaced by BridgeService later
        //         'chain' => 'solana',
        //         'address' => 'SOL' . strtoupper(Str::random(16)),
        //     ]);

        //     // Create balances for USD and USDC
        //     foreach ($currencies as $currency) {
        //         $blockchainWallet->balances()->create([
        //             'asset' => $currency,
        //             'balance' => 0,
        //         ]);
        //     }
        // });
    }
}
