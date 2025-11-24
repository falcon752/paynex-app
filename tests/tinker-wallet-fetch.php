<?php

use App\Models\User;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;
use App\Services\BridgeService;

// ----------------------------
// CONFIGURE USER ID
// ----------------------------
$userId = 42; // change to test another user

// ----------------------------
// FETCH USER
// ----------------------------
$user = User::find($userId);
if (!$user) {
    echo "❌ User with ID {$userId} not found.\n";
    return;
}
echo "✅ User found: {$user->id} ({$user->email})\n";

// ----------------------------
// INIT BRIDGE SERVICE
// ----------------------------
$bridge = new BridgeService();

// ----------------------------
// STEP 1: CHECK KYC STATUS & BASE ENDORSEMENT
// ----------------------------
$status = $bridge->checkKycStatus($user->bridge_customer_id ?? '');
if (!$status) {
    echo "❌ Failed to fetch KYC status. Check bridge_customer_id.\n";
    return;
}

echo "🔹 KYC Status: {$status['kyc_status']}\n";
echo "🔹 Base Endorsement: {$status['base_endorsement']}\n";

if ($status['kyc_status'] !== 'approved') {
    echo "⚠️ User KYC is not approved yet. Wallet creation postponed.\n";
}

if ($status['base_endorsement'] !== 'approved') {
    echo "⚠️ User base endorsement is not approved yet. Wallet creation postponed.\n";
}

// ----------------------------
// STEP 2: CHECK IF WALLET ALREADY EXISTS
// ----------------------------
$existingWallet = BlockchainWallet::where('user_id', $user->id)->first();
if ($existingWallet) {
    echo "ℹ️ User already has a blockchain wallet:\n";
    print_r($existingWallet->toArray());
    return;
} else {
    echo "ℹ️ No existing blockchain wallet found. Proceeding...\n";
}

// ----------------------------
// STEP 3: CREATE WALLET IF VERIFIED
// ----------------------------
if ($status['kyc_status'] === 'approved' && $status['base_endorsement'] === 'approved') {
    $walletData = $bridge->createWallet($user->bridge_customer_id);
    if (!$walletData || !isset($walletData['id'], $walletData['address'])) {
        echo "❌ Wallet creation failed. Response:\n";
        print_r($walletData);
        return;
    }

    echo "✅ Wallet created in Bridge successfully:\n";
    print_r($walletData);

    // ----------------------------
    // STEP 4: SAVE LOCALLY
    // ----------------------------
    $blockchainWallet = BlockchainWallet::create([
        'user_id' => $user->id,
        'bridge_wallet_id' => $walletData['id'],
        'chain' => $walletData['chain'] ?? 'solana',
        'address' => $walletData['address'],
    ]);

    echo "✅ BlockchainWallet saved locally:\n";
    print_r($blockchainWallet->toArray());

    // ----------------------------
    // STEP 5: INITIALIZE BALANCES
    // ----------------------------
    $currencies = ['USD', 'USDC'];
    foreach ($currencies as $currency) {
        WalletBalance::create([
            'blockchain_wallet_id' => $blockchainWallet->id,
            'currency' => $currency,
            'balance' => 0,
        ]);
    }
    echo "✅ Wallet balances initialized for: " . implode(', ', $currencies) . "\n";
} else {
    echo "⚠️ Wallet creation skipped because user is not fully verified.\n";
}

// ----------------------------
// STEP 6: FETCH ALL BRIDGE WALLETS
// ----------------------------
$allWallets = $bridge->getWallets($user->bridge_customer_id);
echo "🔹 All wallets from Bridge:\n";
print_r($allWallets);
