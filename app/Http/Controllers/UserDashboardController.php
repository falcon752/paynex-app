<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Services\BridgeService;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bridgeKycLink = null;

        if ($user->bridge_customer_id) {
            $bridge = new BridgeService();
            $endorsements = $user->user_type === 'business' ? ['sepa'] : [];

            // Get or create a fresh KYC link
            $kycData = $bridge->getOrCreateKycLink($user);

            $bridgeKycLink = $kycData['url'] ?? null;

            // Update user record if new KYC link ID is returned
            if (!empty($kycData['id']) && $user->kyc_link_id !== $kycData['id']) {
                $user->update([
                    'kyc_link_id' => $kycData['id'],
                    'kyc_status' => $user->kyc_status ?? 'in_progress',
                ]);
            }
        }

        // Fetch wallet balances and transactions
        $usdWallet = $user->walletByCurrency('USD');
        $usdcWallet = $user->walletByCurrency('USDC');

        $transactions = collect();
        if ($usdWallet) $transactions = $transactions->merge($usdWallet->transactions);
        if ($usdcWallet) $transactions = $transactions->merge($usdcWallet->transactions);
        $transactions = $transactions->sortByDesc('created_at');

        return view('public.dashboard', [
            'usdWallet' => $usdWallet,
            'usdcWallet' => $usdcWallet,
            'transactions' => $transactions,
            'bridgeKycLink' => $bridgeKycLink,
            'kycStatus' => $user->kyc_status,
        ]);
    }
}
