<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add extra fields to blockchain_wallets
        Schema::table('blockchain_wallets', function (Blueprint $table) {
            $table->string('customer_id')->after('bridge_wallet_id');
            $table->json('tags')->nullable()->after('address');
            $table->timestamp('bridge_created_at')->nullable()->after('tags');
            $table->timestamp('bridge_updated_at')->nullable()->after('bridge_created_at');
            $table->json('raw_data')->nullable()->after('bridge_updated_at');
        });

        // Add extra fields to wallet_balances
        Schema::table('wallet_balances', function (Blueprint $table) {
            $table->string('chain')->nullable()->after('currency');
            $table->string('contract_address')->nullable()->after('chain');
            $table->json('raw_data')->nullable()->after('contract_address');
        });
    }

    public function down(): void
    {
        Schema::table('blockchain_wallets', function (Blueprint $table) {
            $table->dropColumn([
                'customer_id', 'tags', 'bridge_created_at', 'bridge_updated_at', 'raw_data'
            ]);
        });

        Schema::table('wallet_balances', function (Blueprint $table) {
            $table->dropColumn([
                'chain', 'contract_address', 'raw_data'
            ]);
        });
    }
};
