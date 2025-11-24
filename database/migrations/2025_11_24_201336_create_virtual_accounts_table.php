<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('virtual_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('bridge_virtual_account_id')->unique();
            $table->string('currency', 10); // USD, EUR, etc.
            $table->string('status')->default('pending'); // activated, pending
            $table->decimal('balance', 20, 8)->default(0); // optional, if you want local tracking
            $table->json('source_deposit_instructions')->nullable(); // bank info
            $table->json('destination')->nullable(); // wallet or crypto address
            $table->decimal('developer_fee_percent', 5, 2)->default(0);
            $table->json('raw_data')->nullable(); // store full Bridge API response

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('virtual_accounts');
    }
};
