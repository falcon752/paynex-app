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

    // Users who NEED wallet activation
    $eligibleUsers = User::whereNotNull('bridge_customer_id')
        ->where('endorsement_status', 'approved')
        ->withCount('blockchainWallets')
        ->having('blockchain_wallets_count', '=', 0)
        ->orderBy('created_at', 'desc')
        ->get();

    // Users who ALREADY HAVE wallets
    $usersWithWallets = User::whereHas('blockchainWallets')
        ->withCount('blockchainWallets')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('admin.wallet-activation.index', [
        'users' => $eligibleUsers,
        'usersWithWallets' => $usersWithWallets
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

        // 1. Fetch all wallets
        $allWallets = $bridge->getWallets($user->bridge_customer_id);
        $allWalletsData = $allWallets['data'] ?? [];

        // 2. If no wallet locally, create one
        if (!$user->blockchainWallets()->exists() && $user->endorsement_status === 'approved') {
            $newWallet = $bridge->createWallet($user->bridge_customer_id);

            if ($newWallet && isset($newWallet['id'], $newWallet['address'])) {
                $allWalletsData[] = $newWallet;
            }
        }

        // 3. Sync wallets and balances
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

            // 4. Fetch existing virtual accounts for this wallet
            $virtualAccounts = $bridge->getVirtualAccounts($user->bridge_customer_id);
            $virtualAccountsData = $virtualAccounts['data'] ?? [];

            // 5. If no virtual account exists, create one
            if (empty($virtualAccountsData) && isset($walletData['address'])) {
                $newVirtualAccount = $bridge->createVirtualAccount(
                    $user->bridge_customer_id,
                    'usd',
                    $walletData['address']
                );
                if ($newVirtualAccount) {
                    $virtualAccountsData[] = $newVirtualAccount;
                }
            }

            // 6. Sync virtual accounts to local DB
            foreach ($virtualAccountsData as $va) {
                \App\Models\VirtualAccount::updateOrCreate(
                    ['bridge_virtual_account_id' => $va['id']],
                    [
                        'user_id' => $user->id,
                        'currency' => $va['source_deposit_instructions']['currency'] ?? 'usd',
                        'status' => $va['status'] ?? 'activated',
                        'balance' => $va['balance'] ?? 0,
                        'source_deposit_instructions' => $va['source_deposit_instructions'] ?? null,
                        'destination' => $va['destination'] ?? null,
                        'developer_fee_percent' => $va['developer_fee_percent'] ?? 0,
                        'raw_data' => $va,
                    ]
                );
            }
        }

        return back()->with('success', 'Wallets and virtual accounts synced successfully.');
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
