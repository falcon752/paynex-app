<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\VirtualAccount;
use App\Services\BridgeService;

class CreateVirtualAccounts extends Command
{
    protected $signature = 'bridge:create-virtual-accounts';
    protected $description = 'Create virtual accounts for existing users with wallets';

    public function handle()
    {
        $bridge = new BridgeService();

        // Fetch all users with a blockchain wallet but no virtual account
        $users = User::whereHas('blockchainWallets')
            ->doesntHave('virtualAccounts')
            ->get();

        if ($users->isEmpty()) {
            $this->info("No users found that need virtual accounts.");
            return;
        }

        foreach ($users as $user) {
            $wallet = $user->blockchainWallets()->first(); // Assuming 1 wallet per user

            if (!$wallet || !$wallet->address) {
                $this->warn("User {$user->id} has no wallet or wallet address, skipping...");
                continue;
            }

            if (!$user->bridge_customer_id) {
                $this->warn("User {$user->id} has no Bridge customer ID, skipping...");
                continue;
            }

            $currency = 'usd'; // Can be dynamic if needed
            $walletAddress = $wallet->address;
            $developerFee = 1.0;

            $this->info("Creating virtual account for user {$user->id} with wallet {$walletAddress}");

            $virtualAccount = $bridge->createVirtualAccount(
                $user->bridge_customer_id,
                $currency,
                $walletAddress,
                $developerFee
            );

            if ($virtualAccount && isset($virtualAccount['id'])) {
                VirtualAccount::create([
                    'user_id' => $user->id,
                    'bridge_virtual_account_id' => $virtualAccount['id'],
                    'currency' => $virtualAccount['destination']['currency'] ?? 'usdc',
                    'status' => $virtualAccount['status'] ?? 'activated',
                    'source_deposit_instructions' => $virtualAccount['source_deposit_instructions'] ?? null,
                    'destination' => $virtualAccount['destination'] ?? null,
                    'developer_fee_percent' => $virtualAccount['developer_fee_percent'] ?? 0,
                    'raw_data' => $virtualAccount,
                ]);

                $this->info("✅ Virtual account created for user {$user->id}");
            } else {
                $this->error("❌ Failed to create virtual account for user {$user->id}");
                \Log::error('Virtual account creation failed', [
                    'user_id' => $user->id,
                    'bridge_customer_id' => $user->bridge_customer_id,
                    'wallet_address' => $walletAddress,
                    'response' => $virtualAccount,
                ]);
            }
        }

        $this->info("Done creating virtual accounts for existing users.");
    }
}
