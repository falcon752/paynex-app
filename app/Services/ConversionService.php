<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Conversion;
use App\Models\LedgerEntry;
use Illuminate\Support\Facades\DB;

class ConversionService
{
    public function convert(Wallet $fromWallet, Wallet $toWallet, float $amount)
    {
        if ($fromWallet->id === $toWallet->id) {
            throw new \Exception("Cannot convert within same wallet");
        }

        if ($fromWallet->balance < $amount) {
            throw new \Exception("Insufficient balance");
        }

        // Set conversion rate (USD <-> USDC = 1)
        $rate = $this->getRate($fromWallet->currency, $toWallet->currency);

        $convertedAmount = $amount * $rate;

        return DB::transaction(function () use (
            $fromWallet, $toWallet, $amount, $convertedAmount, $rate
        ) {
            // Update wallet balances
            $fromWallet->balance -= $amount;
            $toWallet->balance += $convertedAmount;

            $fromWallet->save();
            $toWallet->save();

            // Create conversion record
            $conversion = Conversion::create([
                'user_id' => $fromWallet->user_id,
                'from_wallet_id' => $fromWallet->id,
                'to_wallet_id' => $toWallet->id,
                'from_amount' => $amount,
                'to_amount' => $convertedAmount,
                'rate' => $rate,
            ]);

            // Ledger: debit fromWallet
            LedgerEntry::create([
                'user_id' => $fromWallet->user_id,
                'wallet_id' => $fromWallet->id,
                'type' => 'debit',
                'amount' => $amount,
                'currency' => $fromWallet->currency,
                'reference' => "conversion:" . $conversion->id,
                'metadata' => json_encode([
                    'conversion_id' => $conversion->id,
                    'rate' => $rate
                ])
            ]);

            // Ledger: credit toWallet
            LedgerEntry::create([
                'user_id' => $toWallet->user_id,
                'wallet_id' => $toWallet->id,
                'type' => 'credit',
                'amount' => $convertedAmount,
                'currency' => $toWallet->currency,
                'reference' => "conversion:" . $conversion->id,
                'metadata' => json_encode([
                    'conversion_id' => $conversion->id,
                    'rate' => $rate
                ])
            ]);

            return $conversion->fresh();
        });
    }

    private function getRate($from, $to)
    {
        // USD ↔ USDC = 1:1
        if (($from === 'USD' && $to === 'USDC') || ($from === 'USDC' && $to === 'USD')) {
            return 1;
        }

        throw new \Exception("Conversion rate not implemented");
    }
}
