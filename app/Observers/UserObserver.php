<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    public function created(User $user)
    {
        // Do nothing for Bridge customer creation yet
        // Bridge customer will only be created after KYC approval
        Log::info("New user created, awaiting KYC approval", [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);
    }
}
