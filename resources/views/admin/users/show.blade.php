@extends('admin.layout.index')
@section('title', 'User Details | PAYNEX Admin')
@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <p class="fw-semibold fs-18 mb-0">User Details</p>
            <span class="fs-13 text-muted">View details for {{ $user->first_name }} {{ $user->last_name }}</span>
        </div>
        <div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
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
                            {{ strtoupper(substr($user->first_name, 0, 1)) }}
                        </div>
                        <h5>{{ $user->first_name }} {{ $user->last_name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">User ID</label>
                            <p class="mb-0">{{ $user->id }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Company</label>
                            <p class="mb-0">{{ $user->company_name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Account Status</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'warning' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email Verified</label>
                            <p class="mb-0">
                                @if($user->email_verified_at)
                                    <span class="badge bg-success">Verified</span>
                                    <small class="text-muted d-block">{{ $user->email_verified_at->format('M d, Y H:i') }}</small>
                                @else
                                    <span class="badge bg-warning">Not Verified</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Joined</label>
                            <p class="mb-0">{{ $user->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        @if($user->updated_by)
                            <div class="col-12">
                                <label class="form-label fw-semibold">Last Updated By</label>
                                <p class="mb-0">{{ $user->updatedBy->name ?? 'Admin' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- KYC Information -->
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0">KYC/KYB Verification</h5>
                    </div>
                    <div class="card-tools">
                        @if($user->kycVerification)
                            <a href="{{ route('admin.kyc.show', $user->kycVerification->id) }}" class="btn btn-sm btn-primary">
                                <i class="ri-eye-line me-1"></i>Review KYC
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($user->kycVerification)
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Verification Type</label>
                                <p class="mb-0">
                                    <span class="badge bg-{{ $user->kycVerification->verification_type === 'kyc' ? 'primary' : 'info' }}">
                                        {{ strtoupper($user->kycVerification->verification_type) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="mb-0">
                                    <span class="badge bg-{{ $user->kycVerification->status_color }}">
                                        {{ ucfirst(str_replace('_', ' ', $user->kycVerification->status)) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Submitted</label>
                                <p class="mb-0">{{ $user->kycVerification->submitted_at ? $user->kycVerification->submitted_at->format('M d, Y H:i') : 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Reviewed</label>
                                <p class="mb-0">{{ $user->kycVerification->reviewed_at ? $user->kycVerification->reviewed_at->format('M d, Y H:i') : 'Not Reviewed' }}</p>
                            </div>
                            @if($user->kycVerification->rejection_reason)
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Rejection Reason</label>
                                    <div class="alert alert-danger">
                                        {{ $user->kycVerification->rejection_reason }}
                                    </div>
                                </div>
                            @endif
                            @if($user->kycVerification->admin_notes)
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Admin Notes</label>
                                    <div class="alert alert-info">
                                        {{ $user->kycVerification->admin_notes }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="text-muted">
                                <i class="ri-shield-check-line fs-48 mb-3 d-block"></i>
                                <h6>No KYC Verification</h6>
                                <p>This user has not submitted any KYC/KYB verification yet.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Admin Notes -->
            @if($user->admin_notes)
                <div class="card custom-card mt-3">
                    <div class="card-header">
                        <div class="card-title">
                            <h5 class="mb-0">Admin Notes</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            {{ $user->admin_notes }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="card custom-card mt-3">
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
                            <i class="ri-edit-line me-1"></i>Edit User
                        </a>
                        @if($user->kycVerification)
                            <a href="{{ route('admin.kyc.show', $user->kycVerification->id) }}" class="btn btn-info">
                                <i class="ri-shield-check-line me-1"></i>Review KYC
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection
