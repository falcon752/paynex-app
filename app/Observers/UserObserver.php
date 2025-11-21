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

    // Step 1: Create Bridge customer
    $customer = $bridge->createCustomer([
        'full_name' => $user->name,
        'email' => $user->email,
        'type' => $user->user_type ?? 'individual'
    ]);

    // Step 2: Only proceed if customer was successfully created
    if (!empty($customer['id'])) {

        // Save customer ID first
        $user->updateQuietly([
            'bridge_customer_id' => $customer['id'],
            'kyc_status' => 'not_started',
        ]);

        // Step 3: Generate KYC link immediately
        $kyc = $bridge->getOrCreateKycLink($user);

        if (!empty($kyc['id'])) {
            // Save KYC link details
            $user->updateQuietly([
                'bridge_kyc_link_id' => $kyc['id'],
                'kyc_link' => $kyc['url'],
            ]);
        } else {
            Log::warning("Failed to generate KYC link for user ID {$user->id}");
        }

    } else {
        Log::warning("Failed to create Bridge customer for user ID {$user->id}");
    }
}

}
