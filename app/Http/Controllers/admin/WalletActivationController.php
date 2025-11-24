<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Services\BridgeService;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;

class WalletActivationController extends Controller
{
    /**
     * Show eligible users for wallet activation
     */
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $eligibleUsers = User::whereNotNull('bridge_customer_id')
            ->where('endorsement_status', 'approved')
            ->withCount('blockchainWallets')
            ->having('blockchain_wallets_count', '=', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.wallet-activation.index', [
            'users' => $eligibleUsers
        ]);
    }

    /**
     * Sync all Bridge wallets (existing and new) to local DB, and create virtual accounts
     */
    public function storeBridgeWallets($userId)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $user = User::find($userId);
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        $bridge = new BridgeService();

        // Fetch all wallets from Bridge
        $allWallets = $bridge->getWallets($user->bridge_customer_id);
        $allWalletsData = $allWallets['data'] ?? [];

        // Create a new wallet if user has none locally and is approved
        if (!$user->blockchainWallets()->exists() && $user->endorsement_status === 'approved') {
            $newWallet = $bridge->createWallet($user->bridge_customer_id);

            if ($newWallet && isset($newWallet['id'], $newWallet['address'])) {
                $allWalletsData[] = $newWallet;

                // Create a USD virtual account automatically for this wallet
                $virtualAccount = $bridge->createVirtualAccount(
                    $user->bridge_customer_id,
                    'usd', 
                    $newWallet['address']
                );

                \Log::info('Created new Bridge wallet and virtual account for user', [
                    'user_id' => $user->id,
                    'wallet_id' => $newWallet['id'],
                    'virtual_account_id' => $virtualAccount['id'] ?? null,
                ]);
            }
        }

        // Save/update all wallets and balances locally
        foreach ($allWalletsData as $walletData) {
            $blockchainWallet = BlockchainWallet::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'bridge_wallet_id' => $walletData['id'],
                ],
                [
                    'customer_id' => $walletData['customer_id'] ?? null,
                    'chain' => $walletData['chain'] ?? 'solana',
                    'address' => $walletData['address'] ?? null,
                    'tags' => $walletData['tags'] ?? [],
                    'bridge_created_at' => $walletData['created_at'] ?? null,
                    'bridge_updated_at' => $walletData['updated_at'] ?? null,
                    'raw_data' => $walletData,
                ]
            );

            foreach ($walletData['balances'] ?? [] as $balance) {
                WalletBalance::updateOrCreate(
                    [
                        'blockchain_wallet_id' => $blockchainWallet->id,
                        'currency' => $balance['currency'],
                    ],
                    [
                        'balance' => $balance['balance'] ?? 0,
                        'chain' => $balance['chain'] ?? $walletData['chain'] ?? 'solana',
                        'contract_address' => $balance['contract_address'] ?? null,
                        'raw_data' => $balance,
                    ]
                );
            }
        }

        return back()->with('success', 'All Bridge wallets, virtual accounts, and balances stored/updated locally.');
    }

    /**
     * Activate a wallet (alias to storeBridgeWallets)
     */
    public function activate($userId)
    {
        return $this->storeBridgeWallets($userId);
    }

    /**
     * Sync existing Bridge wallets (alias to storeBridgeWallets)
     */
    public function syncWallets($userId)
    {
        return $this->storeBridgeWallets($userId);
    }
}
