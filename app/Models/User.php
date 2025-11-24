<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;
use App\Models\Transaction;
use App\Models\VirtualAccount;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'name', 'email', 'company_name',
        'password', 'status', 'admin_notes', 'updated_by',
        'bridge_customer_id', 'kyc_link_id', 'user_type',
        'kyc_status', 'endorsement_status',
    ];

    protected $hidden = [
        'password', 'remember_token'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Accessor for full name
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    // Relation: all blockchain wallets for this user
    public function blockchainWallets()
    {
        return $this->hasMany(BlockchainWallet::class);
    }

    // Relation: all wallet balances via blockchain wallets
    public function walletBalances()
    {
        return $this->hasManyThrough(
            WalletBalance::class,
            BlockchainWallet::class,
            'user_id',             // Foreign key on BlockchainWallet
            'blockchain_wallet_id' // Foreign key on WalletBalance
        );
    }

    /**
     * Fetch wallet balance for a specific currency
     */
    public function walletByCurrency(string $currency): ?WalletBalance
    {
        return $this->walletBalances()->where('currency', $currency)->first();
    }

    /**
     * Fetch blockchain wallet by currency
     */
    public function blockchainWalletByCurrency(string $currency): ?BlockchainWallet
    {
        return $this->blockchainWallets()
                    ->whereHas('balances', fn($q) => $q->where('currency', $currency))
                    ->with(['balances' => fn($q) => $q->where('currency', $currency)])
                    ->first();
    }


    // Relation: all virtual accounts for this user
    public function virtualAccounts()
    {
        return $this->hasMany(VirtualAccount::class);
    }


    /**
     * Get all transactions across all wallets
     */
    public function transactions()
    {
        return $this->hasManyThrough(
            Transaction::class,          // Assuming your transaction model
            BlockchainWallet::class,
            'user_id',                   // Foreign key on BlockchainWallet
            'blockchain_wallet_id',      // Foreign key on Transaction
            'id',                        // Local key on User
            'id'                         // Local key on BlockchainWallet
        );
    }

    // KYC relation
    public function kycVerification()
    {
        return $this->hasOne(KycVerification::class)->latestOfMany();
    }

    // Admin who last updated this user
    public function updatedBy()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }
}
