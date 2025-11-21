<?php

namespace App\Observers;

use App\Models\User;
use App\Services\BridgeService;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    public function created(User $user)
    {
        $bridge = new BridgeService();

        try {
            // Generate KYC link (auto-creates customer if missing)
            $kyc = $bridge->getOrCreateKycLink($user);

            $bridgeCustomerId = $kyc['raw']['customer_id'] ?? null;

            if (!$bridgeCustomerId || !$kyc['id']) {
                Log::warning("Failed to generate Bridge customer or KYC link", [
                    'user_id' => $user->id,
                    'kyc_response' => $kyc
                ]);
                return;
            }

            // Save Bridge customer ID and KYC link
            $user->updateQuietly([
                'bridge_customer_id' => $bridgeCustomerId,
                'bridge_kyc_link_id' => $kyc['id'],
                'kyc_link' => $kyc['url'],
                'kyc_status' => $kyc['kyc_status'] ?? 'not_started',
            ]);

        } catch (\Exception $e) {
            Log::error("Bridge KYC creation failed for user {$user->id}: " . $e->getMessage());
        }
    }
}
