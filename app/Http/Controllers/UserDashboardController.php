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
    $endorsementStatus = 'not_approved'; // Default value

    if ($user->bridge_customer_id) {
        $bridge = new BridgeService();
        $kycData = $bridge->checkKycStatus($user->bridge_customer_id);

        $endorsementStatus = $kycData['base_endorsement']; // This is what we're concerned with
        $bridgeKycLink = $kycData['raw']['kyc_link'] ?? null; // You can still pass the KYC link URL if needed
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
        'endorsementStatus' => $endorsementStatus, // Pass this to the view
    ]);
}

}
