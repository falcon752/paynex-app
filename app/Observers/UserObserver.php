<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Wallet;
use App\Services\BridgeService;
use Illuminate\Support\Str;

class UserObserver
{
    public function created(User $user)
    {
        $bridge = new BridgeService();

        // Step 1: Create Bridge customer
        $bridgeResponse = $bridge->createCustomer([
            'name' => $user->name,
            'email' => $user->email,
        ]);

        if (!empty($bridgeResponse['id'])) {
            $user->update(['bridge_customer_id' => $bridgeResponse['id']]);

            // Step 2: Automatically create wallet for this user
            $walletResponse = $bridge->createWallet($bridgeResponse['id'], 'solana');

            // Step 3: Store wallet locally
            if (!empty($walletResponse['wallet_address'])) {
                Wallet::create([
                    'user_id' => $user->id,
                    'wallet_address' => $walletResponse['wallet_address'],
                    'currency' => 'USD',
                    'balance' => 0,
                ]);
            } else {
                // fallback: create local-only wallet if Bridge fails
                Wallet::create([
                    'user_id' => $user->id,
                    'wallet_address' => 'WALLET_' . strtoupper(Str::random(10)),
                    'currency' => 'USD',
                    'balance' => 0,
                ]);
            }
        }
    }
}
