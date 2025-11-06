<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id',
        'reference',
        'type',
        'amount',
        'fee',
        'currency',
        'status',
        'from_address',
        'to_address',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'amount' => 'decimal:18',
        'fee' => 'decimal:18',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
