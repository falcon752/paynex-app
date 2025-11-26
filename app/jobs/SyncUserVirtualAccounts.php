<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\VirtualAccount;
use App\Services\BridgeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncUserVirtualAccounts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public User $user;

    public $tries = 3; // Retry failed jobs up to 3 times
    public $backoff = [60, 120, 300]; // Exponential backoff

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function handle()
    {
        $bridge = new BridgeService();

        try {
            $bridgeVirtualAccounts = $bridge->getVirtualAccounts($this->user->bridge_customer_id);

            if (!$bridgeVirtualAccounts || empty($bridgeVirtualAccounts['data'])) {
                Log::info("No virtual accounts found for user {$this->user->id}");
                return;
            }

            foreach ($bridgeVirtualAccounts['data'] as $va) {
                VirtualAccount::updateOrCreate(
                    ['bridge_virtual_account_id' => $va['id']],
                    [
                        'user_id' => $this->user->id,
                        'currency' => $va['destination']['currency'] ?? 'usdc',
                        'status' => $va['status'] ?? 'pending',
                        'source_deposit_instructions' => $va['source_deposit_instructions'] ?? null,
                        'destination' => $va['destination'] ?? null,
                        'developer_fee_percent' => $va['developer_fee_percent'] ?? 0,
                        'raw_data' => $va,
                    ]
                );
            }

            Log::info("✅ Synced virtual accounts for user {$this->user->id}");
        } catch (\Exception $e) {
            Log::error("Failed syncing virtual accounts for user {$this->user->id}", [
                'error' => $e->getMessage(),
            ]);

            throw $e; // Allows job retry
        }
    }
}
