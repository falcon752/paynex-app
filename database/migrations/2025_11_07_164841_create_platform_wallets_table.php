<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_wallets', function (Blueprint $table) {
            $table->id();
            $table->string('wallet_name');       // e.g., "Paynex USD Wallet"
            $table->string('wallet_address')->nullable(); // real blockchain wallet in live
            $table->string('currency', 10)->default('USD');
            $table->decimal('balance', 36, 18)->default(0);
            $table->timestamps();
        });

        // Seed a default USD platform wallet
        DB::table('platform_wallets')->insert([
            'wallet_name' => 'Paynex USD Wallet',
            'currency' => 'USD',
            'balance' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_wallets');
    }
};
