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
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Get the platform wallet
     */
    protected function getPlatformWallet(): PlatformWallet
    {
        return PlatformWallet::first();
    }

    /**
     * Show the transfer page
     */
    public function showTransferPage()
    {
        $user = auth()->user();

        $kycVerification = $user->kycVerification; // uses latestOfMany relationship
        $usdWallet = $user->walletByCurrency('USD');
        $usdcWallet = $user->walletByCurrency('USDC');

        $transactions = Transaction::whereIn('wallet_id', $user->wallets->pluck('id'))
            ->latest()
            ->take(10)
            ->get();

        return view('public.transfer', compact('kycVerification', 'usdWallet', 'usdcWallet', 'transactions'));

    }

    /**
     * Charge account creation fee
     */
    public function createAccountFee(User $user, string $currency = 'USD')
    {
        $wallet = $user->walletByCurrency($currency);

        if (!$wallet) {
            return response()->json(['error' => "Wallet for currency {$currency} not found"], 404);
        }

        $fee = TransactionFee::accountCreationFee($user->type);
        $platformWallet = $this->getPlatformWallet();

        $transaction = DB::transaction(function () use ($wallet, $platformWallet, $fee, $currency) {
            $wallet->update(['balance' => $wallet->balance - $fee]);
            $platformWallet->credit($fee);

            return Transaction::create([
                'wallet_id' => $wallet->id,
                'reference' => Str::uuid(),
                'type' => 'deposit',
                'amount' => $fee,
                'fee' => $fee,
                'currency' => $currency,
                'status' => 'completed',
                'metadata' => ['note' => 'Account creation fee'],
            ]);
        });

        return response()->json($transaction);
    }

    /**
     * Handle inbound deposit
     */
    public function inboundDeposit(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $wallet = Wallet::find($request->wallet_id);
        $amount = $request->amount;
        $currency = $wallet->currency;
        $fee = TransactionFee::inboundFee($amount);
        $platformWallet = $this->getPlatformWallet();

        $transaction = DB::transaction(function () use ($wallet, $platformWallet, $amount, $fee, $currency) {
            $wallet->update(['balance' => $wallet->balance + ($amount - $fee)]);
            $platformWallet->credit($fee);

            return Transaction::create([
                'wallet_id' => $wallet->id,
                'reference' => Str::uuid(),
                'type' => 'deposit',
                'amount' => $amount,
                'fee' => $fee,
                'currency' => $currency,
                'status' => 'completed',
                'metadata' => ['note' => 'Inbound payment fee applied'],
            ]);
        });

        return response()->json($transaction);
    }

    /**
     * Handle outbound withdrawal
     */
    public function outboundWithdrawal(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'amount' => 'required|numeric|min:0.01',
            'to_address' => 'required|string',
        ]);

        $wallet = Wallet::find($request->wallet_id);
        $amount = $request->amount;
        $currency = $wallet->currency;
        $to_address = $request->to_address;
        $fee = TransactionFee::outboundFee($amount);
        $platformWallet = $this->getPlatformWallet();

        if ($wallet->balance < $amount) {
            return response()->json(['error' => 'Insufficient balance'], 400);
        }

        $transaction = DB::transaction(function () use ($wallet, $platformWallet, $amount, $fee, $currency, $to_address) {
            $wallet->update(['balance' => $wallet->balance - $amount]);
            $platformWallet->credit($fee);

            return Transaction::create([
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
        });

        return response()->json($transaction);
    }

    /**
     * Internal transfer between wallets
     */
    public function internalTransfer(Request $request)
    {
        $request->validate([
            'from_currency' => 'required|string|in:USD,USDC',
            'to_currency' => 'required|string|in:USD,USDC',
            'amount' => 'required|numeric|min:0.01',
            'recipient' => 'required|string', // this will be wallet_address
        ]);

        $user = auth()->user();
        $fromWallet = $user->walletByCurrency($request->from_currency);
        $toWallet = Wallet::where('wallet_address', $request->recipient)->first();

        if (!$fromWallet) {
            return response()->json(['success' => false, 'message' => 'Your wallet not found'], 404);
        }

        if (!$toWallet) {
            return response()->json(['success' => false, 'message' => 'Recipient wallet not found'], 404);
        }

        if ($fromWallet->currency !== $toWallet->currency) {
            return response()->json(['success' => false, 'message' => 'Cannot transfer between different currencies'], 400);
        }

        if ($fromWallet->balance < $request->amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient balance'], 400);
        }

        $transaction = DB::transaction(function () use ($fromWallet, $toWallet, $request) {
            $fromWallet->update(['balance' => $fromWallet->balance - $request->amount]);
            $toWallet->update(['balance' => $toWallet->balance + $request->amount]);

            return Transaction::create([
                'wallet_id' => $fromWallet->id,
                'reference' => Str::uuid(),
                'type' => 'transfer',
                'amount' => $request->amount,
                'fee' => 0,
                'currency' => $fromWallet->currency,
                'status' => 'completed',
                'from_address' => $fromWallet->wallet_address,
                'to_address' => $toWallet->wallet_address,
                'metadata' => ['note' => 'Internal transfer via wallet address'],
            ]);
        });

        return response()->json(['success' => true, 'transaction' => $transaction]);
    }


}
