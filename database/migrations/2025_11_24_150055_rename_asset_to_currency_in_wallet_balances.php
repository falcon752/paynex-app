<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_balances', function (Blueprint $table) {
            // Rename `asset` column to `currency`
            $table->renameColumn('asset', 'currency');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_balances', function (Blueprint $table) {
            // Rollback: rename `currency` back to `asset`
            $table->renameColumn('currency', 'asset');
        });
    }
};
