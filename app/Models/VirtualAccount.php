<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VirtualAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bridge_virtual_account_id',
        'currency',
        'status',
        // 'balance',
        'source_deposit_instructions',
        'destination',
        'developer_fee_percent',
        'raw_data',
    ];

    protected $casts = [
        'source_deposit_instructions' => 'array',
        'destination' => 'array',
        'raw_data' => 'array',
        // 'balance' => 'decimal:8',
        'developer_fee_percent' => 'decimal:2',
    ];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
