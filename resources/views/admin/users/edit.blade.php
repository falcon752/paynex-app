@extends('admin.layout.index')
@section('title', 'Edit User | PAYNEX Admin')
@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <p class="fw-semibold fs-18 mb-0">Edit User</p>
            <span class="fs-13 text-muted">Update user status and information for {{ $user->first_name }} {{ $user->last_name }}</span>
        </div>
        <div>
            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line me-1"></i>Back to User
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ri-error-warning-line me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
                            <label class="form-label fw-semibold">Current Status</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'warning' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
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

        <!-- Edit Form -->
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0">Update User Status</h5>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="status" class="form-label fw-semibold">Account Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                <div class="form-text">Active users can access the platform, suspended users cannot.</div>
                            </div>
                            
                            <div class="col-12">
                                <label for="admin_notes" class="form-label fw-semibold">Admin Notes</label>
                                <textarea class="form-control" id="admin_notes" name="admin_notes" rows="4" placeholder="Add any notes about this user...">{{ old('admin_notes', $user->admin_notes) }}</textarea>
                                <div class="form-text">These notes are only visible to admins and will be logged for audit purposes.</div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Update User
                            </button>
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary">
                                <i class="ri-close-line me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- KYC Information -->
            @if($user->kycVerification)
                <div class="card custom-card mt-3">
                    <div class="card-header">
                        <div class="card-title">
                            <h5 class="mb-0">KYC/KYB Verification</h5>
                        </div>
                        <div class="card-tools">
                            <a href="{{ route('admin.kyc.show', $user->kycVerification->id) }}" class="btn btn-sm btn-primary">
                                <i class="ri-eye-line me-1"></i>Review KYC
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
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
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    </div>
</div>
@endsection
