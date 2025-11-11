<?php

namespace App\Services;

use App\Models\PlatformWallet;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Exception;

class PlatformWithdrawService
{
    /**
     * Simulate a platform withdrawal.
     *
     * @param float $amount Amount to withdraw
     * @param string $toAddress External address to send to
     * @param string $currency Currency code (default USD)
     * @return array
     * @throws Exception
     */
    public static function withdraw(float $amount, string $toAddress, string $currency = 'USD')
    {
        // Load platform wallet
        $wallet = PlatformWallet::where('currency', $currency)->firstOrFail();

        // Check balance
        if ($wallet->balance < $amount) {
            throw new Exception('Insufficient platform balance.');
        }

        // Deduct balance
        $wallet->debit($amount);

        // Create simulated transaction record
        $transaction = Transaction::create([
            'wallet_id' => $wallet->id, // link to platform wallet
            'reference' => Str::uuid(),
            'type' => 'platform_withdrawal',
            'amount' => $amount,
            'fee' => 0,
            'currency' => $currency,
            'status' => 'pending', // could be 'completed' if you want to auto-finalize in sandbox
            'from_address' => $wallet->wallet_address ?? 'PLATFORM_WALLET', // optional
            'to_address' => $toAddress,
            'metadata' => [
                'note' => 'Simulated platform withdrawal (sandbox)',
            ],
        ]);

        return [
            'success' => true,
            'message' => 'Withdrawal simulated successfully',
            'transaction' => $transaction,
            'new_balance' => $wallet->fresh()->balance,
        ];
    }
}
