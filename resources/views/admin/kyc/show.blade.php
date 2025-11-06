@extends('admin.layout.index')
@section('title', 'Review KYC Verification | PAYNEX Admin')
@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <p class="fw-semibold fs-18 mb-0">Review KYC Verification</p>
            <span class="fs-13 text-muted">Review and approve/reject KYC verification for {{ $kycVerification->user->first_name }} {{ $kycVerification->user->last_name }}</span>
        </div>
        <div>
            <a href="{{ route('admin.kyc.index') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line me-1"></i>Back to List
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-check-line me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- User Information -->
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0">User Information</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar avatar-xl bg-primary text-white rounded-circle mx-auto mb-2">
                            {{ strtoupper(substr($kycVerification->user->first_name, 0, 1)) }}
                        </div>
                        <h5>{{ $kycVerification->user->first_name }} {{ $kycVerification->user->last_name }}</h5>
                        <p class="text-muted">{{ $kycVerification->user->email }}</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Company</label>
                            <p class="mb-0">{{ $kycVerification->user->company_name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Account Status</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $kycVerification->user->status === 'active' ? 'success' : 'warning' }}">
                                    {{ ucfirst($kycVerification->user->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Joined</label>
                            <p class="mb-0">{{ $kycVerification->user->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verification Details -->
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0">Verification Details</h5>
                    </div>
                    <div class="card-tools">
                        <span class="badge bg-{{ $kycVerification->status_color }} fs-12">
                            {{ ucfirst(str_replace('_', ' ', $kycVerification->status)) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Personal Information -->
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Personal Information</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <p class="mb-0">{{ $kycVerification->first_name }} {{ $kycVerification->middle_name }} {{ $kycVerification->last_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date of Birth</label>
                                <p class="mb-0">{{ $kycVerification->date_of_birth->format('M d, Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nationality</label>
                                <p class="mb-0">{{ $kycVerification->nationality }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <p class="mb-0">{{ $kycVerification->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <p class="mb-0">{{ $kycVerification->phone_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Occupation</label>
                                <p class="mb-0">{{ $kycVerification->occupation }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Residential Address</label>
                                <p class="mb-0">{{ $kycVerification->residential_address }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Source of Funds</label>
                                <p class="mb-0">{{ $kycVerification->source_of_funds }}</p>
                            </div>
                        </div>
                    </div>

                    @if($kycVerification->verification_type === 'kyb')
                        <!-- Business Information -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Business Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Legal Business Name</label>
                                    <p class="mb-0">{{ $kycVerification->legal_business_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Country of Incorporation</label>
                                    <p class="mb-0">{{ $kycVerification->country_of_incorporation }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Registration Number</label>
                                    <p class="mb-0">{{ $kycVerification->registration_number }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Date of Incorporation</label>
                                    <p class="mb-0">{{ $kycVerification->date_of_incorporation->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Business Entity Type</label>
                                    <p class="mb-0">{{ $kycVerification->business_entity_type }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Business Email</label>
                                    <p class="mb-0">{{ $kycVerification->business_email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Business Phone</label>
                                    <p class="mb-0">{{ $kycVerification->business_phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nature of Business</label>
                                    <p class="mb-0">{{ $kycVerification->nature_of_business }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Registered Business Address</label>
                                    <p class="mb-0">{{ $kycVerification->registered_business_address }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Expected Monthly Volume</label>
                                    <p class="mb-0">{{ $kycVerification->expected_monthly_volume }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Authorized Signatory -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Authorized Signatory</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <p class="mb-0">{{ $kycVerification->signatory_full_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Role/Title</label>
                                    <p class="mb-0">{{ $kycVerification->signatory_role }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">ID Type</label>
                                    <p class="mb-0">{{ $kycVerification->signatory_id_type }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">ID Number</label>
                                    <p class="mb-0">{{ $kycVerification->signatory_id_number }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Documents -->
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Documents</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Government ID</label>
                                @if($kycVerification->government_id_path)
                                    <div>
                                        <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'government_id']) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="ri-download-line me-1"></i>Download
                                        </a>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Not uploaded</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Selfie</label>
                                @if($kycVerification->selfie_path)
                                    <div>
                                        <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'selfie']) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="ri-download-line me-1"></i>Download
                                        </a>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Not uploaded</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Proof of Address</label>
                                @if($kycVerification->proof_of_address_path)
                                    <div>
                                        <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'proof_of_address']) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="ri-download-line me-1"></i>Download
                                        </a>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Not uploaded</p>
                                @endif
                            </div>

                            @if($kycVerification->verification_type === 'kyb')
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Certificate of Incorporation</label>
                                    @if($kycVerification->certificate_of_incorporation_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'certificate_of_incorporation']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Business Bank Statement</label>
                                    @if($kycVerification->business_bank_statement_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'business_bank_statement']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Business Address Proof</label>
                                    @if($kycVerification->business_address_proof_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'business_address_proof']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tax Identification</label>
                                    @if($kycVerification->tax_identification_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'tax_identification']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Ownership List</label>
                                    @if($kycVerification->ownership_list_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'ownership_list']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Signatory ID</label>
                                    @if($kycVerification->signatory_id_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'signatory_id']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Signatory Selfie</label>
                                    @if($kycVerification->signatory_selfie_path)
                                        <div>
                                            <a href="{{ route('admin.kyc.download', [$kycVerification->id, 'signatory_selfie']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line me-1"></i>Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Not uploaded</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Admin Notes -->
                    @if($kycVerification->admin_notes)
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Admin Notes</h6>
                            <div class="alert alert-info">
                                {{ $kycVerification->admin_notes }}
                            </div>
                        </div>
                    @endif

                    <!-- Rejection Reason -->
                    @if($kycVerification->rejection_reason)
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Rejection Reason</h6>
                            <div class="alert alert-danger">
                                {{ $kycVerification->rejection_reason }}
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    @if($kycVerification->status === 'pending')
                        <div class="d-flex gap-2">
                            <form method="POST" action="{{ route('admin.kyc.approve', $kycVerification->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Approve this verification?')">
                                    <i class="ri-check-line me-1"></i>Approve
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.kyc.under-review', $kycVerification->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-info" onclick="return confirm('Mark as under review?')">
                                    <i class="ri-eye-line me-1"></i>Under Review
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-danger" onclick="showRejectModal()">
                                <i class="ri-close-line me-1"></i>Reject
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject KYC Verification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.kyc.reject', $kycVerification->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason *</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="admin_notes" class="form-label">Admin Notes</label>
                        <textarea class="form-control" id="admin_notes" name="admin_notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Verification</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRejectModal() {
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}
</script>
@endsection
