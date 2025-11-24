<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\BridgeService;
use Illuminate\Support\Facades\Log;

class SyncWallets extends Command
{
    protected $signature = 'bridge:sync-wallets';
    protected $description = 'Sync wallets & balances for all Bridge customers';

    public function handle()
    {
        $bridge = new BridgeService();
        $users = User::whereNotNull('bridge_customer_id')->get();

        foreach ($users as $user) {
            $this->syncWalletsForUser($user, $bridge);
        }

        $this->info("Synced wallets for " . count($users) . " users.");
    }

    protected function syncWalletsForUser(User $user, BridgeService $bridge): void
    {
        $allWallets = $bridge->getWallets($user->bridge_customer_id);
        $allWalletsData = $allWallets['data'] ?? [];

        foreach ($allWalletsData as $walletData) {
            $blockchainWallet = \App\Models\BlockchainWallet::updateOrCreate(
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
                \App\Models\WalletBalance::updateOrCreate(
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

            Log::info('Wallet synced', [
                'user_id' => $user->id,
                'wallet_id' => $walletData['id'],
            ]);
        }
    }
}
