<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Jobs\SyncUserVirtualAccounts;

class SyncVirtualAccounts extends Command
{
    protected $signature = 'bridge:sync-virtual-accounts';
    protected $description = 'Sync existing virtual accounts from Bridge to local DB using queues';

    public function handle()
    {
        $this->info("Dispatching jobs to sync virtual accounts...");

        // Process users in chunks to avoid memory spikes
        \App\Models\User::whereNotNull('bridge_customer_id')
            ->chunk(100, function ($users) {
                foreach ($users as $user) {
                    SyncUserVirtualAccounts::dispatch($user);
                    $this->info("Dispatched job for user {$user->id}");
                }
            });

        $this->info("All jobs dispatched. Processing will happen in the background via queue workers.");
    }
}


//php artisan queue:work --queue=default --sleep=1 --tries=3
