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

    /**
     * Charge account creation fee on a specific currency wallet
     */
    public function createAccountFee(User $user, string $currency = 'USD')
    {
        $wallet = $user->walletByCurrency($currency);
        if (!$wallet) {
            return response()->json(['error' => "Wallet for currency {$currency} not found"], 404);
        }

        $fee = TransactionFee::accountCreationFee($user->type);
        $platformWallet = $this->getPlatformWallet();

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'reference' => Str::uuid(),
            'type' => 'deposit',
            'amount' => $fee,
            'fee' => $fee,
            'currency' => $currency,
            'status' => 'completed',
            'metadata' => ['note' => 'Account creation fee'],
        ]);

        $wallet->decrement('balance', $fee);
        $platformWallet->credit($fee);

        return response()->json($transaction);
    }

    /**
     * Handle inbound deposit for a specific wallet
     */
    public function inboundDeposit(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $wallet = Wallet::find($request->wallet_id);
        $currency = $wallet->currency;
        $amount = $request->amount;
        $fee = TransactionFee::inboundFee($amount);
        $platformWallet = $this->getPlatformWallet();

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'reference' => Str::uuid(),
            'type' => 'deposit',
            'amount' => $amount,
            'fee' => $fee,
            'currency' => $currency,
            'status' => 'completed',
            'metadata' => ['note' => 'Inbound payment fee applied'],
        ]);

        $wallet->increment('balance', $amount - $fee);
        $platformWallet->credit($fee);

        return response()->json($transaction);
    }

    /**
     * Handle outbound withdrawal from a specific wallet
     */
    public function outboundWithdrawal(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'amount' => 'required|numeric|min:0.01',
            'to_address' => 'required|string',
        ]);

        $wallet = Wallet::find($request->wallet_id);
        $currency = $wallet->currency;
        $amount = $request->amount;
        $to_address = $request->to_address;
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
            'currency' => $currency,
            'status' => 'pending',
            'to_address' => $to_address,
            'metadata' => ['note' => 'Outbound fee applied'],
        ]);

        $wallet->decrement('balance', $amount);
        $platformWallet->credit($fee);

        return response()->json($transaction);
    }

    /**
     * Internal transfer between wallets
     */
    public function internalTransfer(Request $request)
    {
        $request->validate([
            'from_wallet_id' => 'required|exists:wallets,id',
            'to_wallet_id' => 'required|exists:wallets,id|different:from_wallet_id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $fromWallet = Wallet::find($request->from_wallet_id);
        $toWallet = Wallet::find($request->to_wallet_id);

        // Validate currency
        if ($fromWallet->currency !== $toWallet->currency) {
            return response()->json(['error' => 'Cannot transfer between different currencies'], 400);
        }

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
            'currency' => $fromWallet->currency,
            'status' => 'completed',
            'from_address' => $fromWallet->wallet_address,
            'to_address' => $toWallet->wallet_address,
            'metadata' => ['note' => 'Internal transfer, no fee applied'],
        ]);

        return response()->json($transaction);
    }
}
