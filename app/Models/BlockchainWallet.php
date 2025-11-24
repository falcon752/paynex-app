<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\WalletBalance;

class BlockchainWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bridge_wallet_id',
        'customer_id',
        'chain',
        'address',
        'tags',
        'bridge_created_at',
        'bridge_updated_at',
        'raw_data',
    ];

    protected $casts = [
        'tags' => 'array',
        'raw_data' => 'array',
        'bridge_created_at' => 'datetime',
        'bridge_updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function balances()
    {
        return $this->hasMany(WalletBalance::class);
    }
}
