<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlatformWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_name',
        'wallet_address',
        'currency',
        'balance',
    ];

    public function credit(float $amount)
    {
        $this->increment('balance', $amount);
        return $this;
    }

    public function debit(float $amount)
    {
        $this->decrement('balance', $amount);
        return $this;
    }
}
    