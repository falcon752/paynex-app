@extends('public.layout')
@section('title', 'KYC/KYB Verification | PAYNEX')
@section('content')
<!-- ======== KYC Section ======== -->
<section class="KYC">
  <div class="container-fluid">
    <!-- KYC Header -->
    <div class="kyc-header">
      <div class="d-flex justify-content-between align-items-center">
        <div class="kyc-title">
          <h1>KYC / KYB Verification</h1>
          <p>Complete your identity verification to access all PAYNEX features</p>
        </div>
        <div class="kyc-icon">
          <i class="fa-solid fa-shield-check"></i>
        </div>
      </div>
    </div>

    @if($kycVerification && $kycVerification->status !== 'rejected')
      <!-- Existing Verification Status -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="status-card">
            <div class="status-header">
              <h3>Verification Status</h3>
            </div>
            <div class="status-content">
              <div class="status-info">
                <div class="status-badge {{ $kycVerification->status_color }}">
                  {{ ucfirst(str_replace('_', ' ', $kycVerification->status)) }}
                </div>
                <p>Your {{ strtoupper($kycVerification->verification_type) }} verification is {{ $kycVerification->status }}.</p>
                @if($kycVerification->rejection_reason)
                  <div class="rejection-reason">
                    <strong>Reason:</strong> {{ $kycVerification->rejection_reason }}
                  </div>
                @endif
                @if($kycVerification->submitted_at)
                  <p><strong>Submitted:</strong> {{ $kycVerification->submitted_at->format('M d, Y H:i') }}</p>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    @else
      <!-- KYC Form -->
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <form method="POST" action="{{ route('kyc.store') }}" enctype="multipart/form-data" class="kyc-form">
            @csrf
            
            @if(session('success'))
              <div class="alert alert-success">
                <i class="fa-solid fa-check-circle"></i>
                {{ session('success') }}
              </div>
            @endif

            @if(session('error'))
              <div class="alert alert-danger">
                <i class="fa-solid fa-exclamation-circle"></i>
                {{ session('error') }}
              </div>
            @endif

            <!-- Verification Type Selection -->
            <div class="form-section">
              <div class="section-header">
                <h3>Verification Type</h3>
                <p>Choose the type of verification you need</p>
              </div>
              <div class="verification-type-selector">
                <div class="type-option">
                  <input type="radio" id="kyc" name="verification_type" value="kyc" {{ old('verification_type') == 'kyc' ? 'checked' : '' }}>
                  <label for="kyc">
                    <div class="type-icon">
                      <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="type-info">
                      <h4>KYC (Know Your Customer)</h4>
                      <p>Individual verification for personal accounts</p>
                    </div>
                  </label>
                </div>
                <div class="type-option">
                  <input type="radio" id="kyb" name="verification_type" value="kyb" {{ old('verification_type') == 'kyb' ? 'checked' : '' }}>
                  <label for="kyb">
                    <div class="type-icon">
                      <i class="fa-solid fa-building"></i>
                    </div>
                    <div class="type-info">
                      <h4>KYB (Know Your Business)</h4>
                      <p>Business verification for corporate accounts</p>
                    </div>
                  </label>
                </div>
              </div>
              @error('verification_type')
                <span class="error-message">{{ $message }}</span>
              @enderror
            </div>

            <!-- Personal Information (KYC) -->
            <div class="form-section" id="kyc-personal-info">
              <div class="section-header">
                <h3>Personal Information</h3>
                <p>Your basic personal details for KYC verification</p>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" class="form-control" 
                           value="{{ old('first_name') }}" required>
                    @error('first_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="middle_name">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name" class="form-control" 
                           value="{{ old('middle_name') }}">
                    @error('middle_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" class="form-control" 
                           value="{{ old('last_name') }}" required>
                    @error('last_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="date_of_birth">Date of Birth *</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" 
                           value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="nationality">Nationality *</label>
                    <input type="text" id="nationality" name="nationality" class="form-control" 
                           value="{{ old('nationality') }}" required>
                    @error('nationality')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="{{ old('email') }}" required>
                    @error('email')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="phone_number">Phone Number *</label>
                    <input type="tel" id="phone_number" name="phone_number" class="form-control" 
                           value="{{ old('phone_number') }}" required>
                    @error('phone_number')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="occupation">Occupation / Source of Funds *</label>
                    <input type="text" id="occupation" name="occupation" class="form-control" 
                           value="{{ old('occupation') }}" required>
                    @error('occupation')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <div class="form-group">
                    <label for="residential_address">Residential Address *</label>
                    <textarea id="residential_address" name="residential_address" class="form-control" 
                              rows="3" required>{{ old('residential_address') }}</textarea>
                    @error('residential_address')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <div class="form-group">
                    <label for="source_of_funds">Source of Funds (Detailed) *</label>
                    <textarea id="source_of_funds" name="source_of_funds" class="form-control" 
                              rows="3" required>{{ old('source_of_funds') }}</textarea>
                    @error('source_of_funds')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Business Information (KYB) -->
            <div class="form-section" id="kyb-business-info" style="display: none;">
              <div class="section-header">
                <h3>Basic Business Information</h3>
                <p>Complete business details for KYB verification</p>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="legal_business_name">Legal Business Name *</label>
                    <input type="text" id="legal_business_name" name="legal_business_name" class="form-control" 
                           value="{{ old('legal_business_name') }}">
                    @error('legal_business_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="country_of_incorporation">Country of Incorporation *</label>
                    <input type="text" id="country_of_incorporation" name="country_of_incorporation" class="form-control" 
                           value="{{ old('country_of_incorporation') }}">
                    @error('country_of_incorporation')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="registration_number">Registration Number *</label>
                    <input type="text" id="registration_number" name="registration_number" class="form-control" 
                           value="{{ old('registration_number') }}" placeholder="EIN for U.S., CAC for Nigeria">
                    @error('registration_number')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="date_of_incorporation">Date of Incorporation *</label>
                    <input type="date" id="date_of_incorporation" name="date_of_incorporation" class="form-control" 
                           value="{{ old('date_of_incorporation') }}">
                    @error('date_of_incorporation')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="business_entity_type">Type of Business Entity *</label>
                    <select id="business_entity_type" name="business_entity_type" class="form-control">
                      <option value="">Select Entity Type</option>
                      <option value="LLC" {{ old('business_entity_type') == 'LLC' ? 'selected' : '' }}>LLC</option>
                      <option value="Corporation" {{ old('business_entity_type') == 'Corporation' ? 'selected' : '' }}>Corporation</option>
                      <option value="Sole Proprietor" {{ old('business_entity_type') == 'Sole Proprietor' ? 'selected' : '' }}>Sole Proprietor</option>
                      <option value="Partnership" {{ old('business_entity_type') == 'Partnership' ? 'selected' : '' }}>Partnership</option>
                      <option value="Limited Partnership" {{ old('business_entity_type') == 'Limited Partnership' ? 'selected' : '' }}>Limited Partnership</option>
                      <option value="Other" {{ old('business_entity_type') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('business_entity_type')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <div class="form-group">
                    <label for="registered_business_address">Registered Business Address *</label>
                    <textarea id="registered_business_address" name="registered_business_address" class="form-control" 
                              rows="3">{{ old('registered_business_address') }}</textarea>
                    @error('registered_business_address')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="business_email">Business Email *</label>
                    <input type="email" id="business_email" name="business_email" class="form-control" 
                           value="{{ old('business_email') }}">
                    @error('business_email')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="business_phone">Business Phone *</label>
                    <input type="tel" id="business_phone" name="business_phone" class="form-control" 
                           value="{{ old('business_phone') }}">
                    @error('business_phone')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="nature_of_business">Nature of Business / Industry *</label>
                    <input type="text" id="nature_of_business" name="nature_of_business" class="form-control" 
                           value="{{ old('nature_of_business') }}">
                    @error('nature_of_business')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="expected_monthly_volume">Expected Monthly Transaction Volume *</label>
                    <select id="expected_monthly_volume" name="expected_monthly_volume" class="form-control">
                      <option value="">Select Volume Range</option>
                      <option value="Under $10,000" {{ old('expected_monthly_volume') == 'Under $10,000' ? 'selected' : '' }}>Under $10,000</option>
                      <option value="$10,000 - $50,000" {{ old('expected_monthly_volume') == '$10,000 - $50,000' ? 'selected' : '' }}>$10,000 - $50,000</option>
                      <option value="$50,000 - $100,000" {{ old('expected_monthly_volume') == '$50,000 - $100,000' ? 'selected' : '' }}>$50,000 - $100,000</option>
                      <option value="$100,000 - $500,000" {{ old('expected_monthly_volume') == '$100,000 - $500,000' ? 'selected' : '' }}>$100,000 - $500,000</option>
                      <option value="$500,000 - $1,000,000" {{ old('expected_monthly_volume') == '$500,000 - $1,000,000' ? 'selected' : '' }}>$500,000 - $1,000,000</option>
                      <option value="Over $1,000,000" {{ old('expected_monthly_volume') == 'Over $1,000,000' ? 'selected' : '' }}>Over $1,000,000</option>
                    </select>
                    @error('expected_monthly_volume')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Authorized Signatory Details (KYB) -->
            <div class="form-section" id="kyb-signatory-info" style="display: none;">
              <div class="section-header">
                <h3>Authorized Signatory Details</h3>
                <p>Information about the authorized signatory for the business</p>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="signatory_full_name">Full Name *</label>
                    <input type="text" id="signatory_full_name" name="signatory_full_name" class="form-control" 
                           value="{{ old('signatory_full_name') }}">
                    @error('signatory_full_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="signatory_role">Role / Title *</label>
                    <input type="text" id="signatory_role" name="signatory_role" class="form-control" 
                           value="{{ old('signatory_role') }}" placeholder="CEO, Director, etc.">
                    @error('signatory_role')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="signatory_id_type">ID Document Type *</label>
                    <select id="signatory_id_type" name="signatory_id_type" class="form-control">
                      <option value="">Select ID Type</option>
                      <option value="Passport" {{ old('signatory_id_type') == 'Passport' ? 'selected' : '' }}>Passport</option>
                      <option value="Driver's License" {{ old('signatory_id_type') == 'Driver\'s License' ? 'selected' : '' }}>Driver's License</option>
                      <option value="National ID" {{ old('signatory_id_type') == 'National ID' ? 'selected' : '' }}>National ID</option>
                    </select>
                    @error('signatory_id_type')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="signatory_id_number">ID Document Number *</label>
                    <input type="text" id="signatory_id_number" name="signatory_id_number" class="form-control" 
                           value="{{ old('signatory_id_number') }}">
                    @error('signatory_id_number')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Document Uploads -->
            <div class="form-section">
              <div class="section-header">
                <h3>Document Uploads</h3>
                <p>Upload required documents for verification</p>
              </div>
              
              <!-- KYC Documents -->
              <div id="kyc-documents">
                <h4>Personal Documents (KYC)</h4>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="government_id">Valid Government ID *</label>
                      <input type="file" id="government_id" name="government_id" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf" required>
                      <small class="form-text text-muted">Passport preferred, Driver's License or National ID accepted</small>
                      @error('government_id')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="selfie">Selfie for Liveness Check *</label>
                      <input type="file" id="selfie" name="selfie" class="form-control" 
                             accept=".jpg,.jpeg,.png" required>
                      <small class="form-text text-muted">Clear selfie holding your ID document</small>
                      @error('selfie')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <label for="proof_of_address">Proof of Address *</label>
                      <input type="file" id="proof_of_address" name="proof_of_address" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf" required>
                      <small class="form-text text-muted">Utility Bill or Bank Statement within 3 months</small>
                      @error('proof_of_address')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>

              <!-- KYB Documents -->
              <div id="kyb-documents" style="display: none;">
                <h4>Business Documents (KYB)</h4>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="certificate_of_incorporation">Certificate of Incorporation / Business Registration *</label>
                      <input type="file" id="certificate_of_incorporation" name="certificate_of_incorporation" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf">
                      @error('certificate_of_incorporation')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="business_bank_statement">Business Bank Statement (Last 3 Months) *</label>
                      <input type="file" id="business_bank_statement" name="business_bank_statement" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf">
                      @error('business_bank_statement')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="business_address_proof">Proof of Business Address *</label>
                      <input type="file" id="business_address_proof" name="business_address_proof" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf">
                      <small class="form-text text-muted">Utility Bill or Lease Agreement</small>
                      @error('business_address_proof')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="tax_identification">Tax Identification (EIN or TIN) *</label>
                      <input type="file" id="tax_identification" name="tax_identification" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf">
                      @error('tax_identification')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="ownership_list">Ownership / Shareholder List *</label>
                      <input type="file" id="ownership_list" name="ownership_list" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf">
                      <small class="form-text text-muted">Showing % ownership</small>
                      @error('ownership_list')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="signatory_id">Signatory ID Document *</label>
                      <input type="file" id="signatory_id" name="signatory_id" class="form-control" 
                             accept=".jpg,.jpeg,.png,.pdf">
                      @error('signatory_id')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <label for="signatory_selfie">Signatory Selfie for Verification *</label>
                      <input type="file" id="signatory_selfie" name="signatory_selfie" class="form-control" 
                             accept=".jpg,.jpeg,.png">
                      <small class="form-text text-muted">Clear selfie of the authorized signatory</small>
                      @error('signatory_selfie')
                        <span class="error-message">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="form-section">
              <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg">
                  <i class="fa-solid fa-paper-plane"></i>
                  Submit Verification
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    @endif
  </div>
</section>

<!-- JavaScript for form handling -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const verificationTypeRadios = document.querySelectorAll('input[name="verification_type"]');
    const kycPersonalInfo = document.getElementById('kyc-personal-info');
    const kybBusinessInfo = document.getElementById('kyb-business-info');
    const kybSignatoryInfo = document.getElementById('kyb-signatory-info');
    const kycDocuments = document.getElementById('kyc-documents');
    const kybDocuments = document.getElementById('kyb-documents');
    
    function toggleSections() {
        const selectedType = document.querySelector('input[name="verification_type"]:checked')?.value;
        
        if (selectedType === 'kyc') {
            kycPersonalInfo.style.display = 'block';
            kybBusinessInfo.style.display = 'none';
            kybSignatoryInfo.style.display = 'none';
            kycDocuments.style.display = 'block';
            kybDocuments.style.display = 'none';
            
            // Make KYC fields required
            document.getElementById('first_name').required = true;
            document.getElementById('last_name').required = true;
            document.getElementById('date_of_birth').required = true;
            document.getElementById('nationality').required = true;
            document.getElementById('email').required = true;
            document.getElementById('phone_number').required = true;
            document.getElementById('occupation').required = true;
            document.getElementById('residential_address').required = true;
            document.getElementById('source_of_funds').required = true;
            document.getElementById('government_id').required = true;
            document.getElementById('selfie').required = true;
            document.getElementById('proof_of_address').required = true;
            
            // Make KYB fields not required
            document.getElementById('legal_business_name').required = false;
            document.getElementById('country_of_incorporation').required = false;
            document.getElementById('registration_number').required = false;
            document.getElementById('date_of_incorporation').required = false;
            document.getElementById('business_entity_type').required = false;
            document.getElementById('registered_business_address').required = false;
            document.getElementById('business_email').required = false;
            document.getElementById('business_phone').required = false;
            document.getElementById('nature_of_business').required = false;
            document.getElementById('expected_monthly_volume').required = false;
            document.getElementById('signatory_full_name').required = false;
            document.getElementById('signatory_role').required = false;
            document.getElementById('signatory_id_type').required = false;
            document.getElementById('signatory_id_number').required = false;
            document.getElementById('certificate_of_incorporation').required = false;
            document.getElementById('business_bank_statement').required = false;
            document.getElementById('business_address_proof').required = false;
            document.getElementById('tax_identification').required = false;
            document.getElementById('ownership_list').required = false;
            document.getElementById('signatory_id').required = false;
            document.getElementById('signatory_selfie').required = false;
            
        } else if (selectedType === 'kyb') {
            kycPersonalInfo.style.display = 'block';
            kybBusinessInfo.style.display = 'block';
            kybSignatoryInfo.style.display = 'block';
            kycDocuments.style.display = 'block';
            kybDocuments.style.display = 'block';
            
            // Make all fields required for KYB
            document.getElementById('first_name').required = true;
            document.getElementById('last_name').required = true;
            document.getElementById('date_of_birth').required = true;
            document.getElementById('nationality').required = true;
            document.getElementById('email').required = true;
            document.getElementById('phone_number').required = true;
            document.getElementById('occupation').required = true;
            document.getElementById('residential_address').required = true;
            document.getElementById('source_of_funds').required = true;
            document.getElementById('legal_business_name').required = true;
            document.getElementById('country_of_incorporation').required = true;
            document.getElementById('registration_number').required = true;
            document.getElementById('date_of_incorporation').required = true;
            document.getElementById('business_entity_type').required = true;
            document.getElementById('registered_business_address').required = true;
            document.getElementById('business_email').required = true;
            document.getElementById('business_phone').required = true;
            document.getElementById('nature_of_business').required = true;
            document.getElementById('expected_monthly_volume').required = true;
            document.getElementById('signatory_full_name').required = true;
            document.getElementById('signatory_role').required = true;
            document.getElementById('signatory_id_type').required = true;
            document.getElementById('signatory_id_number').required = true;
            document.getElementById('government_id').required = true;
            document.getElementById('selfie').required = true;
            document.getElementById('proof_of_address').required = true;
            document.getElementById('certificate_of_incorporation').required = true;
            document.getElementById('business_bank_statement').required = true;
            document.getElementById('business_address_proof').required = true;
            document.getElementById('tax_identification').required = true;
            document.getElementById('ownership_list').required = true;
            document.getElementById('signatory_id').required = true;
            document.getElementById('signatory_selfie').required = true;
        }
    }
    
    verificationTypeRadios.forEach(radio => {
        radio.addEventListener('change', toggleSections);
    });
    
    // Initialize on page load
    toggleSections();
});
</script>

<style>
/* Enhanced KYC Form Styles */
.kyc-form {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.form-section {
    margin-bottom: 40px;
    padding: 25px;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    background: #f8f9fa;
}

.section-header {
    margin-bottom: 25px;
    text-align: center;
}

.section-header h3 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 8px;
}

.section-header p {
    color: #6c757d;
    margin: 0;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
    display: block;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
}

.error-message {
    color: #dc3545;
    font-size: 12px;
    margin-top: 5px;
    display: block;
}

.verification-type-selector {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}

.type-option {
    position: relative;
}

.type-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.type-option label {
    display: flex;
    align-items: center;
    padding: 20px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.type-option input[type="radio"]:checked + label {
    border-color: #007bff;
    background: #f8f9ff;
}

.type-icon {
    font-size: 24px;
    color: #007bff;
    margin-right: 15px;
}

.type-info h4 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-weight: 600;
}

.type-info p {
    margin: 0;
    color: #6c757d;
    font-size: 14px;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border: none;
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

.alert {
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 25px;
    border: none;
}

.alert-success {
    background: #d4edda;
    color: #155724;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
}

.status-card {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
}

.status-card h3 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 20px;
}

.status-card p {
    color: #2c3e50;
    font-size: 1rem;
    margin-bottom: 10px;
}

.status-card strong {
    color: #2c3e50;
    font-weight: 600;
}

.status-badge {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    margin-bottom: 15px;
}

.status-badge.warning {
    background: #fff3cd;
    color: #856404;
}

.status-badge.info {
    background: #d1ecf1;
    color: #0c5460;
}

.status-badge.success {
    background: #d4edda;
    color: #155724;
}

.status-badge.danger {
    background: #f8d7da;
    color: #721c24;
}

.rejection-reason {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
    text-align: left;
    color: #2c3e50;
}

.rejection-reason strong {
    color: #2c3e50;
    font-weight: 600;
}

@media (max-width: 768px) {
    .verification-type-selector {
        grid-template-columns: 1fr;
    }
    
    .kyc-form {
        padding: 20px;
    }
    
    .form-section {
        padding: 20px;
    }
}
</style>
@endsection
      