<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kyc_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Verification Type
            $table->enum('verification_type', ['kyc', 'kyb'])->default('kyc');
            $table->enum('status', ['pending', 'under_review', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            
            // Basic Information
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('nationality');
            $table->text('residential_address');
            $table->string('email');
            $table->string('phone_number');
            $table->string('occupation');
            $table->text('source_of_funds');
            
            // Business Information (for KYB)
            $table->string('legal_business_name')->nullable();
            $table->string('country_of_incorporation')->nullable();
            $table->string('registration_number')->nullable(); // EIN for US, CAC for Nigeria
            $table->date('date_of_incorporation')->nullable();
            $table->string('business_entity_type')->nullable(); // LLC, Corp, etc.
            $table->text('registered_business_address')->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_phone')->nullable();
            $table->string('nature_of_business')->nullable();
            $table->string('expected_monthly_volume')->nullable();
            
            // Authorized Signatory (for KYB)
            $table->string('signatory_full_name')->nullable();
            $table->string('signatory_role')->nullable();
            $table->string('signatory_id_type')->nullable();
            $table->string('signatory_id_number')->nullable();
            
            // Document Paths
            $table->string('government_id_path')->nullable();
            $table->string('selfie_path')->nullable();
            $table->string('proof_of_address_path')->nullable();
            $table->string('certificate_of_incorporation_path')->nullable();
            $table->string('business_bank_statement_path')->nullable();
            $table->string('business_address_proof_path')->nullable();
            $table->string('tax_identification_path')->nullable();
            $table->string('ownership_list_path')->nullable();
            $table->string('signatory_id_path')->nullable();
            $table->string('signatory_selfie_path')->nullable();
            
            // Verification Details
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->text('admin_notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_verifications');
    }
};