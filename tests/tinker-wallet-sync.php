<?php

use App\Models\User;
use App\Http\Controllers\Admin\WalletActivationController;

$controller = new WalletActivationController();
$users = User::where('endorsement_status', 'approved')->get();

foreach ($users as $user) {
    $controller->storeBridgeWallets($user->id);
    \Log::info("Processed user in Tinker", ['user_id' => $user->id]);
}
