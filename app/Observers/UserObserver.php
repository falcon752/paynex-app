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

        // Step 1: Create Bridge customer
        $bridgeResponse = $bridge->createCustomer([
            'full_name' => $user->name,
            'email' => $user->email,
            'type' => 'individual',
        ]);

        $bridgeCustomerId = $bridgeResponse['customer_id'] ?? $bridgeResponse['id'] ?? null;

        if ($bridgeCustomerId) {
            // Step 2: Save Bridge customer ID
            $user->bridge_customer_id = $bridgeCustomerId;
            $user->saveQuietly();

            // Step 3: Create wallet for that Bridge customer
            $walletResponse = $bridge->createWallet($bridgeCustomerId, 'solana');

            // Only create wallet if Bridge returned a valid address
            if (!empty($walletResponse) && !empty($walletResponse['address'])) {
                Wallet::create([
                    'user_id' => $user->id,
                    'wallet_address' => $walletResponse['address'],
                    'currency' => 'USD',
                    'balance' => 0,
                    'is_active' => true,
                ]);
            } else {
                Log::error('Bridge wallet creation failed', [
                    'user_id' => $user->id,
                    'bridge_customer_id' => $bridgeCustomerId,
                    'response' => $walletResponse,
                ]);
            }
        }
    }
}
