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
        $endorsementStatus = 'not_approved'; // Default value if no endorsement data is available

        if ($user->bridge_customer_id) {
            $bridge = new BridgeService();

            // Fetch the endorsement status directly from the Bridge API
            $kycData = $bridge->checkKycStatus($user->bridge_customer_id);

            // Get the base endorsement status from the fetched data
            $endorsementStatus = $kycData['base_endorsement'] ?? 'not_approved';

            // Get or create a fresh KYC link (still using the previous logic for KYC link generation)
            $kycData = $bridge->getOrCreateKycLink($user);
            $bridgeKycLink = $kycData['url'] ?? null;

            // Optionally update user record if you want to store the KYC link ID
            if (!empty($kycData['id']) && $user->kyc_link_id !== $kycData['id']) {
                $user->update([
                    'kyc_link_id' => $kycData['id'],
                    'kyc_status' => $user->kyc_status ?? 'in_progress', // This can be kept or removed as we no longer rely on it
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
            'endorsementStatus' => $endorsementStatus, // Pass endorsement status to the view
        ]);
    }
}
