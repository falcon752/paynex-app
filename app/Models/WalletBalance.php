<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BlockchainWallet;

class WalletBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'blockchain_wallet_id',
        'currency',
        'balance',
    ];

    /**
     * The blockchain wallet this balance belongs to
     */
    public function blockchainWallet()
    {
        return $this->belongsTo(BlockchainWallet::class);
    }
}
