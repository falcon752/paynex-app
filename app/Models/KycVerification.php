<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_type',
        'status',
        'rejection_reason',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'nationality',
        'residential_address',
        'email',
        'phone_number',
        'occupation',
        'source_of_funds',
        'legal_business_name',
        'country_of_incorporation',
        'registration_number',
        'date_of_incorporation',
        'business_entity_type',
        'registered_business_address',
        'business_email',
        'business_phone',
        'nature_of_business',
        'expected_monthly_volume',
        'signatory_full_name',
        'signatory_role',
        'signatory_id_type',
        'signatory_id_number',
        'government_id_path',
        'selfie_path',
        'proof_of_address_path',
        'certificate_of_incorporation_path',
        'business_bank_statement_path',
        'business_address_proof_path',
        'tax_identification_path',
        'ownership_list_path',
        'signatory_id_path',
        'signatory_selfie_path',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'admin_notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_incorporation' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the user that owns the KYC verification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who reviewed the KYC verification.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Check if verification is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if verification is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if verification is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if verification is under review.
     */
    public function isUnderReview(): bool
    {
        return $this->status === 'under_review';
    }

    /**
     * Get the full name of the person.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }

    /**
     * Get the status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'under_review' => 'info',
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'secondary'
        };
    }
}