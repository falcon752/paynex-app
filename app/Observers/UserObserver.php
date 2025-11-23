<?php

namespace App\Observers;

use App\Models\User;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;
use App\Services\BridgeService;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    public function created(User $user)
    {
        $bridge = new BridgeService();

        try {
            // 1️ Create or fetch KYC link (auto-creates Bridge customer)
            $kyc = $bridge->getOrCreateKycLink($user);
            $customerId = $kyc['raw']['customer_id'] ?? null;

            if (!$customerId) {
                Log::warning('Bridge: missing customer_id', [
                    'user_id' => $user->id,
                    'kyc_response' => $kyc
                ]);
                return;
            }

            // Save KYC info to user table
            $user->updateQuietly([
                'bridge_customer_id' => $customerId,
                'bridge_kyc_link_id' => $kyc['id'],
                'kyc_link' => $kyc['url'],
                'kyc_status' => $kyc['kyc_status'] ?? 'not_started',
            ]);

            // 2️ Check if blockchain wallet already exists
            $existingWallet = BlockchainWallet::where('user_id', $user->id)->first();
            if ($existingWallet) {
                Log::info("User {$user->id} already has a blockchain wallet.");
                return;
            }

            // 3️ Check KYC and endorsement status
            $status = $bridge->checkKycStatus($customerId);
            if ($status['kyc_status'] !== 'approved' || $status['base_endorsement'] !== 'approved') {
                Log::info("User {$user->id} is not fully verified. KYC or base endorsement not approved yet.");
                return; // postpone wallet creation
            }

            // 4️ Create blockchain wallet in Bridge
            $walletData = $bridge->createWallet($customerId);
            if (!$walletData || !isset($walletData['id'], $walletData['address'])) {
                Log::error('Bridge: wallet creation failed', [
                    'user_id' => $user->id,
                    'response' => $walletData
                ]);
                return;
            }

            // 5️ Save BlockchainWallet locally
            $blockchainWallet = BlockchainWallet::create([
                'user_id' => $user->id,
                'bridge_wallet_id' => $walletData['id'],
                'chain' => $walletData['chain'] ?? 'solana',
                'address' => $walletData['address'],
            ]);

            // 6️ Initialize WalletBalance for each currency
            $currencies = ['USD', 'USDC']; // add or remove as needed
            foreach ($currencies as $currency) {
                WalletBalance::create([
                    'blockchain_wallet_id' => $blockchainWallet->id,
                    'currency' => $currency,
                    'balance' => 0,
                ]);
            }

            Log::info("User {$user->id} blockchain wallet and balances created successfully.");

        } catch (\Exception $e) {
            Log::error("Bridge onboarding failed for user {$user->id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
