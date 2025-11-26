<?php

use App\Models\User;
use App\Services\BridgeService;

$bridge = new BridgeService();
$userId = 27;

$user = User::with('blockchainWallets', 'virtualAccounts')->find($userId);

if (!$user) {
    dd("User ID {$userId} not found!");
}

// Check only base endorsement
$endorsements = $bridge->checkKycStatus($user->bridge_customer_id)['raw']['endorsements'] ?? [];
$baseEndorsement = collect($endorsements)->firstWhere('name', 'base')['status'] ?? 'not_approved';

if ($baseEndorsement !== 'approved') {
    echo "User {$user->id} cannot create VA: base endorsement not approved.\n";
    return;
}

echo "Processing user ID {$user->id} with blockchain wallets...\n";

foreach ($user->blockchainWallets as $wallet) {
    // Skip if VA already exists for this wallet
    if ($user->virtualAccounts()->where('bridge_virtual_account_id', $wallet->bridge_wallet_id)->exists()) {
        echo "VA already exists for user {$user->id}, wallet {$wallet->id}\n";
        continue;
    }

    // Create USD virtual account
    $va = $bridge->createVirtualAccount(
        $user->bridge_customer_id,
        'usd', // currency param ignored inside method
        $wallet->address
    );

    if ($va) {
        // Log full API response for debugging
        dump([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'bridge_response' => $va
        ]);

        $user->virtualAccounts()->create([
            'bridge_virtual_account_id' => $va['id'],
            'currency' => 'USD',
            'status' => $va['status'] ?? 'pending',
            'source_deposit_instructions' => $va['source'] ?? null,
            'destination' => $va['destination'] ?? null,
            'developer_fee_percent' => $va['developer_fee_percent'] ?? 0,
            'raw_data' => $va,
        ]);

        echo "VA created for user {$user->id}, wallet {$wallet->id}\n";
    } else {
        echo "Failed to create VA for user {$user->id}, wallet {$wallet->id}. Check logs for API error.\n";
    }
}

echo "Done creating USD virtual accounts for user {$user->id}!\n";
