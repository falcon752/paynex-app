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

        // Create Bridge customer
        $customer = $bridge->createCustomer([
            'full_name' => $user->name,
            'email' => $user->email,
            'type' => $user->user_type ?? 'individual'
        ]);

        if (!empty($customer['id'])) {
            $user->updateQuietly([
                'bridge_customer_id' => $customer['id'],
                'kyc_status' => 'not_started', // initialize status
            ]);
        } else {
            Log::warning("Failed to create Bridge customer for user ID {$user->id}");
        }
    }
}
