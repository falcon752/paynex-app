<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BlockchainWallet;
use App\Models\WalletBalance;
use App\Services\BridgeService;
use Illuminate\Support\Facades\Log;

class InternalWebhookController extends Controller
{
    /**
     * Trigger wallet creation for a user if KYC and base endorsement are approved
     */
    public function createWallet(Request $request)
    {
        $userId = $request->input('user_id');

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $bridge = new BridgeService();
        $status = $bridge->checkKycStatus($user->bridge_customer_id ?? '');

        // Check KYC and base endorsement
        if ($status['kyc_status'] !== 'approved' || $status['base_endorsement'] !== 'approved') {
            Log::info("User {$user->id} is not eligible for wallet creation. KYC or endorsement not approved.");
            return response()->json(['message' => 'User KYC or endorsement not approved.'], 400);
        }

        // Prevent creating multiple wallets
        $existingWallet = BlockchainWallet::where('user_id', $user->id)->first();
        if ($existingWallet) {
            return response()->json([
                'message' => 'User already has a blockchain wallet.',
                'wallet' => $existingWallet
            ]);
        }

        // Create wallet in Bridge
        $walletData = $bridge->createWallet($user->bridge_customer_id);
        if (!$walletData || !isset($walletData['id'], $walletData['address'])) {
            Log::error('Wallet creation failed for user', ['user_id' => $user->id, 'response' => $walletData]);
            return response()->json(['message' => 'Wallet creation failed.'], 500);
        }

        // Save wallet locally
        $blockchainWallet = BlockchainWallet::create([
            'user_id' => $user->id,
            'bridge_wallet_id' => $walletData['id'],
            'chain' => $walletData['chain'] ?? 'solana',
            'address' => $walletData['address'],
        ]);

        // Initialize balances
        $currencies = ['USD', 'USDC']; // adjust as needed
        foreach ($currencies as $currency) {
            WalletBalance::create([
                'blockchain_wallet_id' => $blockchainWallet->id,
                'currency' => $currency,
                'balance' => 0,
            ]);
        }

        Log::info("Wallet created successfully for user {$user->id}.");

        return response()->json([
            'message' => 'Wallet created successfully.',
            'wallet' => $blockchainWallet,
            'balances' => $currencies
        ]);
    }
}
