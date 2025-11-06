<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Services\TransactionFee;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function createAccountFee(User $user)
    {
        $fee = TransactionFee::accountCreationFee($user->type);

        $transaction = Transaction::create([
            'wallet_id' => $user->wallet->id,
            'reference' => Str::uuid(),
            'type' => 'deposit',
            'amount' => $fee,
            'fee' => 0,
            'currency' => 'USD',
            'status' => 'completed',
            'metadata' => ['note' => 'Account creation fee'],
        ]);

        return response()->json($transaction);
    }

    public function inboundDeposit(Request $request, Wallet $wallet)
    {
        $amount = $request->input('amount');
        $fee = TransactionFee::inboundFee($amount);

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'reference' => Str::uuid(),
            'type' => 'deposit',
            'amount' => $amount,
            'fee' => $fee,
            'currency' => 'USD',
            'status' => 'completed',
            'metadata' => ['note' => 'ACH/Wire inbound fee applied'],
        ]);

        $wallet->increment('balance', $amount - $fee);

        return response()->json($transaction);
    }

    public function outboundWithdrawal(Request $request, Wallet $wallet)
    {
        $amount = $request->input('amount');
        $to_address = $request->input('to_address');
        $fee = TransactionFee::outboundFee($amount);

        if ($wallet->balance < $amount) {
            return response()->json(['error' => 'Insufficient balance'], 400);
        }

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'reference' => Str::uuid(),
            'type' => 'withdrawal',
            'amount' => $amount,
            'fee' => $fee,
            'currency' => 'USD',
            'status' => 'pending',
            'to_address' => $to_address,
            'metadata' => ['note' => 'USDC conversion fee applied'],
        ]);

        $wallet->decrement('balance', $amount);

        return response()->json($transaction);
    }
}
