<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Services\BridgeService;

class UserDashboardController extends Controller
{
    // Cache TTL in seconds (optional)
    protected int $cacheTtl = 30; // 30 seconds for near-live updates

    public function index()
    {
        $user = Auth::user();
        $bridgeKycLink = null;
        $endorsementStatus = 'not_approved'; // Default
        $hasWallet = false;

        $usdBalance = null;
        $usdcBalance = null;
        $transactions = collect();

        if ($user->bridge_customer_id) {
            $bridge = new BridgeService();

            // 1. Fetch KYC & endorsement status
            $kycData = Cache::remember(
                "bridge_kyc_status_{$user->id}",
                $this->cacheTtl,
                fn() => $bridge->checkKycStatus($user->bridge_customer_id)
            );

            $endorsementStatus = $kycData['base_endorsement'] ?? 'not_approved';
            $bridgeKycLink = $kycData['raw']['kyc_link'] ?? null;

            // Only fetch balances if KYC approved
            if ($endorsementStatus === 'approved') {

                // 2. USD from virtual account
                $virtualAccounts = Cache::remember(
                    "bridge_virtual_accounts_{$user->id}",
                    $this->cacheTtl,
                    fn() => $bridge->getVirtualAccounts($user->bridge_customer_id) ?? []
                );

                $usdAccount = collect($virtualAccounts)
                    ->firstWhere('currency', 'USD');

                $usdBalance = $usdAccount['balance'] ?? 0;

                // 3. USDC from wallet
                $wallets = Cache::remember(
                    "bridge_wallets_{$user->id}",
                    $this->cacheTtl,
                    fn() => $bridge->getWallets($user->bridge_customer_id) ?? []
                );

                $usdcWallet = collect($wallets)->firstWhere('currency', 'USDC');
                $usdcBalance = $usdcWallet['balance'] ?? 0;

                $hasWallet = $usdAccount || $usdcWallet;

                // 4. Optional: fetch transactions from wallet(s)
                if ($usdcWallet && isset($usdcWallet['transactions'])) {
                    $transactions = $transactions->merge($usdcWallet['transactions']);
                }
                if ($usdAccount && isset($usdAccount['transactions'])) {
                    $transactions = $transactions->merge($usdAccount['transactions']);
                }

                $transactions = $transactions->sortByDesc('created_at');
            }
        }

        return view('public.dashboard', [
            'usdWallet' => (object)['balance' => $usdBalance],
            'usdcWallet' => (object)['balance' => $usdcBalance],
            'transactions' => $transactions,
            'bridgeKycLink' => $bridgeKycLink,
            'endorsementStatus' => $endorsementStatus,
            'hasWallet' => $hasWallet
        ]);
    }
}
