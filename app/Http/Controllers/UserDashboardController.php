<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\KycVerification;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Fetch user wallets by currency
        $usdWallet = Wallet::where('user_id', $user->id)->where('currency', 'USD')->first();
        $usdcWallet = Wallet::where('user_id', $user->id)->where('currency', 'USDC')->first();

        // Fetch KYC/KYB status
        $kycVerification = KycVerification::where('user_id', $user->id)->latest()->first();

        // Fetch transactions from existing wallets
        $transactions = collect();
        if ($usdWallet) {
            $transactions = $transactions->merge($usdWallet->transactions);
        }
        if ($usdcWallet) {
            $transactions = $transactions->merge($usdcWallet->transactions);
        }

        // Sort transactions by most recent
        $transactions = $transactions->sortByDesc('created_at');

        return view('public.dashboard', [
            'usdWallet' => $usdWallet,
            'usdcWallet' => $usdcWallet,
            'kycVerification' => $kycVerification,
            'transactions' => $transactions,
        ]);
    }
}
