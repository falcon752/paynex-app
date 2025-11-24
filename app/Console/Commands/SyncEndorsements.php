<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\BridgeService;
use Illuminate\Support\Facades\Log;

class SyncEndorsements extends Command
{
    protected $signature = 'bridge:sync-endorsements';

    protected $description = 'Sync endorsement & KYC status for all Bridge customers';

    public function handle()
    {
        $bridge = new BridgeService();

        $users = User::whereNotNull('bridge_customer_id')->get();

        foreach ($users as $user) {
            $bridge->updateUserStatusInDb($user);

            Log::info('Endorsement synced', [
                'user_id' => $user->id,
                'customer_id' => $user->bridge_customer_id,
                'endorsement_status' => $user->endorsement_status,
            ]);
        }

        $this->info("Synced " . count($users) . " users.");
    }
}
