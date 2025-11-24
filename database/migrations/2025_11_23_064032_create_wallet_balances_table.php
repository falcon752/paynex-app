<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blockchain_wallet_id')->constrained()->onDelete('cascade');

            $table->string('currency'); 
            $table->decimal('balance', 18, 8)->default(0);

            $table->timestamps();

            $table->unique(['blockchain_wallet_id', 'currency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_balances');
    }
};
