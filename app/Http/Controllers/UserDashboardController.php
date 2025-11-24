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
        $endorsementStatus = 'not_approved'; // Default

        $hasWallet = false;
        $usdWallet = null;
        $usdcWallet = null;
        $transactions = collect();

        if ($user->bridge_customer_id) {
            $bridge = new BridgeService();
            $kycData = $bridge->checkKycStatus($user->bridge_customer_id);

            $endorsementStatus = $kycData['base_endorsement'];
            $bridgeKycLink = $kycData['raw']['kyc_link'] ?? null;

            // Only fetch wallets if KYC is approved
            if ($endorsementStatus === 'approved') {
                $usdWallet = $user->walletByCurrency('USD');
                $usdcWallet = $user->walletByCurrency('USDC');

                $hasWallet = $usdWallet || $usdcWallet;

                if ($usdWallet) {
                    $transactions = $transactions->merge($usdWallet->transactions ?? []);
                }
                if ($usdcWallet) {
                    $transactions = $transactions->merge($usdcWallet->transactions ?? []);
                }
                $transactions = $transactions->sortByDesc('created_at');
            }
        }

        return view('public.dashboard', [
            'usdWallet' => $usdWallet,
            'usdcWallet' => $usdcWallet,
            'transactions' => $transactions,
            'bridgeKycLink' => $bridgeKycLink,
            'endorsementStatus' => $endorsementStatus,
            'hasWallet' => $hasWallet
        ]);
    }
}
