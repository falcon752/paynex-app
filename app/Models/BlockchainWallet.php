<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockchainWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bridge_wallet_id',
        'chain',
        'address',
    ];

    /**
     * The user this blockchain wallet belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Wallet balances for this blockchain wallet
     */
    public function balances()
    {
        return $this->hasMany(WalletBalance::class);
    }
}
