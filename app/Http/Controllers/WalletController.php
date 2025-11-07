<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Services\BridgeService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    protected $bridge;

    public function __construct(BridgeService $bridge)
    {
        $this->bridge = $bridge;
    }

    // public function createWallet(User $user)
    // {
    //     // Create customer in Bridge
    //     $customer = $this->bridge->createCustomer([
    //         'full_name' => $user->name,
    //         'email' => $user->email,
    //         'type' => 'individual',
    //     ]);

    //     // Create wallet in Bridge
    //     $walletData = $this->bridge->createWallet($customer['id']);

    //     // Save in local DB
    //     $wallet = Wallet::create([
    //         'user_id' => $user->id,
    //         'wallet_address' => $walletData['address'],
    //         'currency' => 'USD',
    //         'balance' => 0,
    //     ]);

    //     return response()->json($wallet);
    // }
}
