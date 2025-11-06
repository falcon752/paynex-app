@extends('admin.layout.index')
@section('title', 'KYC/KYB Management | PAYNEX Admin')
@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <p class="fw-semibold fs-18 mb-0">KYC/KYB Management</p>
            <span class="fs-13 text-muted">Review and approve/reject KYC/KYB verifications</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-check-line me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ri-error-warning-line me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- KYC Management Card -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0">KYC/KYB Verifications</h5>
                    </div>
                    <div class="card-tools">
                        <form method="POST" action="{{ route('admin.kyc.bulk-action') }}" id="bulkActionForm" style="display: none;">
                            @csrf
                            <input type="hidden" name="action" id="bulkAction">
                            <input type="hidden" name="kyc_ids" id="bulkKycIds">
                            <input type="hidden" name="rejection_reason" id="bulkRejectionReason">
                            <input type="hidden" name="admin_notes" id="bulkAdminNotes">
                        </form>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('approve')">
                                <i class="ri-check-line me-1"></i>Approve Selected
                            </button>
                            <button type="button" class="btn btn-sm btn-info" onclick="bulkAction('under_review')">
                                <i class="ri-eye-line me-1"></i>Mark Under Review
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="bulkAction('reject')">
                                <i class="ri-close-line me-1"></i>Reject Selected
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th>User</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Reviewed</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kycVerifications as $kyc)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="kyc_ids[]" value="{{ $kyc->id }}" class="form-check-input kyc-checkbox">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm bg-primary text-white rounded-circle me-2">
                                                    {{ strtoupper(substr($kyc->user->first_name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $kyc->user->first_name }} {{ $kyc->user->last_name }}</h6>
                                                    <small class="text-muted">{{ $kyc->user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $kyc->verification_type === 'kyc' ? 'primary' : 'info' }}">
                                                {{ strtoupper($kyc->verification_type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $kyc->status_color }}">
                                                {{ ucfirst(str_replace('_', ' ', $kyc->status)) }}
                                            </span>
                                        </td>
                                        <td>{{ $kyc->submitted_at ? $kyc->submitted_at->format('M d, Y H:i') : 'N/A' }}</td>
                                        <td>{{ $kyc->reviewed_at ? $kyc->reviewed_at->format('M d, Y H:i') : 'Not Reviewed' }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.kyc.show', $kyc->id) }}" class="btn btn-sm btn-info">
                                                    <i class="ri-eye-line"></i> Review
                                                </a>
                                                @if($kyc->status === 'pending')
                                                    <form method="POST" action="{{ route('admin.kyc.approve', $kyc->id) }}" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this verification?')">
                                                            <i class="ri-check-line"></i>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.kyc.reject', $kyc->id) }}" style="display: inline;">
                                                        @csrf
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="showRejectModal({{ $kyc->id }})">
                                                            <i class="ri-close-line"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ri-shield-check-line fs-48 mb-3 d-block"></i>
                                                No KYC verifications found
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $kycVerifications->links() }}
                    </div>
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
            <form method="POST" id="rejectForm">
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
document.addEventListener('DOMContentLoaded', function() {
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const kycCheckboxes = document.querySelectorAll('.kyc-checkbox');
    
    selectAllCheckbox.addEventListener('change', function() {
        kycCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Update select all when individual checkboxes change
    kycCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedBoxes = document.querySelectorAll('.kyc-checkbox:checked');
            selectAllCheckbox.checked = checkedBoxes.length === kycCheckboxes.length;
        });
    });
});

function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.kyc-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one verification.');
        return;
    }
    
    const kycIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (action === 'reject') {
        const reason = prompt('Enter rejection reason:');
        if (!reason) return;
        document.getElementById('bulkRejectionReason').value = reason;
    }
    
    if (confirm(`Are you sure you want to ${action.replace('_', ' ')} ${kycIds.length} verification(s)?`)) {
        document.getElementById('bulkAction').value = action;
        document.getElementById('bulkKycIds').value = JSON.stringify(kycIds);
        document.getElementById('bulkActionForm').submit();
    }
}

function showRejectModal(kycId) {
    document.getElementById('rejectForm').action = `{{ url('admin/kyc') }}/${kycId}/reject`;
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}
</script>
@endsection
