<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Wallet;
use App\Services\BridgeService;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    public function created(User $user)
    {
        $bridge = new BridgeService();

        try {
            // Create or fetch KYC link (auto-creates Bridge customer)
            $kyc = $bridge->getOrCreateKycLink($user);

            $customerId = $kyc['raw']['customer_id'] ?? null;

            if (!$customerId) {
                Log::warning('Bridge: missing customer_id', [
                    'user_id' => $user->id,
                    'kyc_response' => $kyc
                ]);
                return;
            }

            // Save customer + KYC
            $user->updateQuietly([
                'bridge_customer_id' => $customerId,
                'bridge_kyc_link_id' => $kyc['id'],
                'kyc_link' => $kyc['url'],
                'kyc_status' => $kyc['kyc_status'] ?? 'not_started',
            ]);

            // Create blockchain wallet
            $wallet = $bridge->createWallet($customerId);

            if (!$wallet || !isset($wallet['id'], $wallet['address'])) {
                Log::error('Bridge: wallet creation failed', [
                    'user_id' => $user->id,
                    'response' => $wallet
                ]);
                return;
            }

            // Save wallet locally
            Wallet::create([
                'user_id' => $user->id,
                'bridge_wallet_id' => $wallet['id'],
                'chain' => $wallet['chain'] ?? 'solana',
                'address' => $wallet['address'],
            ]);

        } catch (\Exception $e) {
            Log::error("Bridge onboarding failed for user {$user->id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
