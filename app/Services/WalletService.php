<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Str;

class WalletService
{
    public function transferFunds(Wallet $fromWallet, Wallet $toWallet, float $amount, $currency = null): Transaction
    {
        if ($fromWallet->balance < $amount) {
            throw new \Exception('Insufficient balance');
        }

        $fee = TransactionFee::internalTransferFee($amount);
        $netAmount = $amount - $fee;

        $fromWallet->decrement('balance', $amount);
        $toWallet->increment('balance', $netAmount);

        $transaction = Transaction::create([
            'wallet_id' => $fromWallet->id,
            'reference' => (string) Str::uuid(),
            'type' => 'transfer',
            'amount' => $amount,
            'fee' => $fee,
            'currency' => $currency ?? $fromWallet->currency,
            'status' => 'completed',
            'to_address' => $toWallet->wallet_address,
            'metadata' => ['note' => 'Internal wallet transfer'],
        ]);

        return $transaction;
    }
}
