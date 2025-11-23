<?php

use App\Models\User;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;
use App\Services\BridgeService;

echo "=== Fetching or Creating Wallet for User ===\n";

$userId = 1; // CHANGE THIS IF YOU NEED ANOTHER USER
$user = User::find($userId);

if (!$user) {
    echo "User not found.\n";
    return;
}

echo "User found: {$user->id} ({$user->email})\n";

// Step 1: Check for existing local blockchain wallet
$localWallet = BlockchainWallet::where('user_id', $user->id)->first();

if ($localWallet) {
    echo "Local blockchain wallet already exists. ID: {$localWallet->id}\n";
    echo "Address: {$localWallet->address}\n";
    return;
}

// Step 2: Fetch Bridge wallet(s)
$bridge = new BridgeService();
$bridgeWallets = $bridge->getWallets($user->bridge_customer_id);

if (!$bridgeWallets || count($bridgeWallets) === 0) {
    echo "No Bridge wallet found. Creating a new one...\n";

    $createdWallet = $bridge->createWallet($user->bridge_customer_id);

    if (!$createdWallet || !isset($createdWallet['id'])) {
        echo "Bridge wallet creation FAILED.\n";
        return;
    }

    $wallet = $createdWallet;
} else {
    echo "Bridge wallet found. Using existing one.\n";
    $wallet = $bridgeWallets[0];
}

// Step 3: Save BlockchainWallet locally
$bw = BlockchainWallet::create([
    'user_id' => $user->id,
    'bridge_wallet_id' => $wallet['id'],
    'chain' => $wallet['chain'] ?? 'solana',
    'address' => $wallet['address'],
]);

echo "Local blockchain wallet saved.\n";
echo "ID: {$bw->id}\n";
echo "Address: {$bw->address}\n";

// Step 4: Create wallet balances
$currencies = ['USD', 'USDC'];

foreach ($currencies as $cur) {
    $exists = WalletBalance::where('blockchain_wallet_id', $bw->id)
        ->where('currency', $cur)
        ->exists();

    if (!$exists) {
        WalletBalance::create([
            'blockchain_wallet_id' => $bw->id,
            'currency' => $cur,
            'balance' => 0,
        ]);
        echo "Created $cur balance.\n";
    } else {
        echo "$cur balance already exists.\n";
    }
}

echo "=== DONE ===\n";
