<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InternalWebhookController;

class WalletActivationController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        // Fetch users with bridge_customer_id, approved endorsement, and no wallets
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

public function activate($userId)
{
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('admin-login');
    }

    $user = \App\Models\User::find($userId);
    if (!$user) {
        return back()->with('error', 'User not found.');
    }

    $bridge = new \App\Services\BridgeService();

    // Ensure user is approved
    if ($user->endorsement_status !== 'approved') {
        return back()->with('error', 'User endorsement not approved.');
    }

    // Fetch all wallets from Bridge
    $allWallets = $bridge->getWallets($user->bridge_customer_id);
    $allWalletsData = $allWallets['data'] ?? [];

    // Create wallet if user has none locally
    if (!$user->blockchainWallets()->exists()) {
        $walletData = $bridge->createWallet($user->bridge_customer_id);

        if (!$walletData || !isset($walletData['id'], $walletData['address'])) {
            \Log::error('Wallet creation failed', [
                'user_id' => $user->id,
                'response' => $walletData
            ]);
            return back()->with('error', 'Bridge wallet creation failed.');
        }

        $allWalletsData[] = $walletData;
        \Log::info('New wallet created for user', ['user_id' => $user->id, 'wallet_id' => $walletData['id']]);
    }

    // Loop through all wallets and save/update locally
    foreach ($allWalletsData as $walletData) {
        $blockchainWallet = \App\Models\BlockchainWallet::updateOrCreate(
            [
                'user_id' => $user->id,
                'bridge_wallet_id' => $walletData['id'],
            ],
            [
                'chain' => $walletData['chain'] ?? 'solana',
                'address' => $walletData['address'],
            ]
        );

        \Log::info('Saved/updated wallet', [
            'user_id' => $user->id,
            'wallet_id' => $blockchainWallet->bridge_wallet_id,
            'address' => $blockchainWallet->address,
        ]);

        // Save/update all balances for this wallet
        foreach ($walletData['balances'] ?? [] as $balance) {
            $walletBalance = \App\Models\WalletBalance::updateOrCreate(
                [
                    'blockchain_wallet_id' => $blockchainWallet->id,
                    'currency' => $balance['currency'],
                ],
                [
                    'balance' => $balance['balance'],
                ]
            );

            \Log::info('Saved/updated wallet balance', [
                'wallet_id' => $blockchainWallet->bridge_wallet_id,
                'currency' => $walletBalance->currency,
                'balance' => $walletBalance->balance,
            ]);
        }
    }

    return back()->with('success', 'Wallet(s) created/updated successfully.');
}

public function syncWallets($userId)
{
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('admin-login');
    }

    $user = \App\Models\User::find($userId);
    if (!$user) {
        return back()->with('error', 'User not found.');
    }

    $bridge = new \App\Services\BridgeService();

    // Fetch all wallets from Bridge
    $allWallets = $bridge->getWallets($user->bridge_customer_id);
    $allWalletsData = $allWallets['data'] ?? [];

    if (empty($allWalletsData)) {
        return back()->with('info', 'No wallets found on Bridge for this user.');
    }

    foreach ($allWalletsData as $walletData) {
        // Save/update wallet locally
        $blockchainWallet = \App\Models\BlockchainWallet::updateOrCreate(
            [
                'user_id' => $user->id,
                'bridge_wallet_id' => $walletData['id'],
            ],
            [
                'chain' => $walletData['chain'] ?? 'solana',
                'address' => $walletData['address'],
            ]
        );

        // Save/update balances
        foreach ($walletData['balances'] ?? [] as $balance) {
            \App\Models\WalletBalance::updateOrCreate(
                [
                    'blockchain_wallet_id' => $blockchainWallet->id,
                    'currency' => $balance['currency'],
                ],
                [
                    'balance' => $balance['balance'],
                ]
            );
        }
    }

    return back()->with('success', 'All existing Bridge wallets synced to local DB.');
}


}
