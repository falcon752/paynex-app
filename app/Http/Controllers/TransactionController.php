<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\PlatformWallet;
use App\Services\TransactionFee;
use App\Services\WalletService;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    protected function getPlatformWallet(): PlatformWallet
    {
        return PlatformWallet::first();
    }

    public function createAccountFee(User $user)
    {
        $fee = TransactionFee::accountCreationFee($user->type);
        $platformWallet = $this->getPlatformWallet();

        $transaction = Transaction::create([
            'wallet_id' => $user->wallet->id,
            'reference' => Str::uuid(),
            'type' => 'deposit',
            'amount' => $fee,
            'fee' => $fee,
            'currency' => 'USD',
            'status' => 'completed',
            'metadata' => ['note' => 'Account creation fee'],
        ]);

        $user->wallet->decrement('balance', $fee);
        $platformWallet->credit($fee);

        return response()->json($transaction);
    }

    public function inboundDeposit(Request $request, Wallet $wallet)
    {
        $amount = $request->input('amount');
        $fee = TransactionFee::inboundFee($amount);
        $platformWallet = $this->getPlatformWallet();

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'reference' => Str::uuid(),
            'type' => 'deposit',
            'amount' => $amount,
            'fee' => $fee,
            'currency' => 'USD',
            'status' => 'completed',
            'metadata' => ['note' => 'Inbound payment fee applied'],
        ]);

        $wallet->increment('balance', $amount - $fee);
        $platformWallet->credit($fee);

        return response()->json($transaction);
    }

    public function outboundWithdrawal(Request $request, Wallet $wallet)
    {
        $amount = $request->input('amount');
        $to_address = $request->input('to_address');
        $fee = TransactionFee::outboundFee($amount);
        $platformWallet = $this->getPlatformWallet();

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
            'metadata' => ['note' => 'Outbound fee applied'],
        ]);

        $wallet->decrement('balance', $amount);
        $platformWallet->credit($fee);

        return response()->json($transaction);
    }

    public function internalTransfer(Request $request)
    {
        $request->validate([
            'from_wallet_id' => 'required|exists:wallets,id',
            'to_wallet_id' => 'required|exists:wallets,id|different:from_wallet_id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $fromWallet = Wallet::find($request->from_wallet_id);
        $toWallet = Wallet::find($request->to_wallet_id);
        $amount = $request->amount;

        if ($fromWallet->balance < $amount) {
            return response()->json(['error' => 'Insufficient balance'], 400);
        }

        $fromWallet->decrement('balance', $amount);
        $toWallet->increment('balance', $amount);

        $transaction = Transaction::create([
            'wallet_id' => $fromWallet->id,
            'reference' => Str::uuid(),
            'type' => 'transfer',
            'amount' => $amount,
            'fee' => 0,
            'currency' => 'USD',
            'status' => 'completed',
            'from_address' => $fromWallet->wallet_address,
            'to_address' => $toWallet->wallet_address,
            'metadata' => ['note' => 'Internal transfer, no fee applied'],
        ]);

        return response()->json($transaction);
    }
}
