@extends('admin.layout.index')
@section('title', 'Dashboard')

@section('content')
<div class="main-content app-content">
            <div class="container-fluid">


                <!-- Start::page-header -->
                <div class="d-flex align-items-center justify-content-between page-header-breadcrumb flex-wrap gap-2">
                    <div>
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a href="javascript:void(0);">
                                    Dashboards
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Main Dashboard</li>
                        </ol>
                        <h1 class="page-title fw-medium fs-18 mb-0">Main Dashboard</h1>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="btn-list">
                            <button class="btn btn-white btn-wave">
                                <i class="ri-filter-3-line align-middle me-1 lh-1"></i> Filter
                            </button>
                            <button class="btn btn-primary btn-wave me-0">
                                <i class="ri-share-forward-line me-1"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
                <!-- End::page-header -->

                <!-- Start:: row-1 -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="row">
                            <div class="col-xxl-3 col-xl-6">
                                <div class="card custom-card overflow-hidden main-content-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <span class="text-muted d-block mb-1">Total Users</span>
                                                <h4 class="fw-medium mb-0">{{ number_format($dashboardData['totalUsers']) }}</h4>
                                                <small class="text-success">
                                                    <i class="ri-arrow-up-line"></i> +{{ $dashboardData['newUsersThisMonth'] }} this month
                                                </small>
                                            </div>
                                            <div class="lh-1">
                                                <span class="avatar avatar-md avatar-rounded bg-primary">
                                                    <i class="ti ti-users fs-5"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-6">
                                <div class="card custom-card overflow-hidden main-content-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <span class="d-block text-muted mb-1">KYC Verifications</span>
                                                <h4 class="fw-medium mb-0">{{ number_format($dashboardData['totalKycVerifications']) }}</h4>
                                                <small class="text-info">
                                                    <i class="ri-shield-check-line"></i> {{ $dashboardData['approvedKycVerifications'] }} approved
                                                </small>
                                            </div>
                                            <div class="lh-1">
                                                <span class="avatar avatar-md avatar-rounded bg-primary1">
                                                    <i class="ti ti-shield-check fs-5"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-6">
                                <div class="card custom-card overflow-hidden main-content-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <span class="text-muted d-block mb-1">Pending KYC</span>
                                                <h4 class="fw-medium mb-0">{{ number_format($dashboardData['pendingKycVerifications']) }}</h4>
                                                <small class="text-warning">
                                                    <i class="ri-time-line"></i> Awaiting review
                                                </small>
                                            </div>
                                            <div class="lh-1">
                                                <span class="avatar avatar-md avatar-rounded bg-warning">
                                                    <i class="ti ti-clock fs-5"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-6">
                                <div class="card custom-card overflow-hidden main-content-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <span class="text-muted d-block mb-1">Rejected KYC</span>
                                                <h4 class="fw-medium mb-0">{{ number_format($dashboardData['rejectedKycVerifications']) }}</h4>
                                                <small class="text-danger">
                                                    <i class="ri-close-line"></i> Requires attention
                                                </small>
                                            </div>
                                            <div class="lh-1">
                                                <span class="avatar avatar-md avatar-rounded bg-danger">
                                                    <i class="ti ti-x fs-5"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: row-1 -->

                <!-- Start:: row-2 -->
                <div class="row">
                    <div class="col-xl-8">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">Recent KYC Verifications</div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                                <th>Submitted</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($dashboardData['recentKycVerifications'] as $kyc)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm avatar-rounded me-2">
                                                            <i class="ti ti-user fs-4"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-medium">{{ $kyc->user->full_name ?? 'N/A' }}</div>
                                                            <small class="text-muted">{{ $kyc->user->email ?? 'N/A' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ ucfirst($kyc->verification_type) }}</span>
                                                </td>
                                                <td>
                                                    @if($kyc->status == 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif($kyc->status == 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-warning">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $kyc->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.kyc.show', $kyc->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="ti ti-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No KYC verifications found</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">Recent User Registrations</div>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    @forelse($dashboardData['recentUsers'] as $user)
                                    <div class="list-group-item px-0">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm avatar-rounded me-3">
                                                <i class="ti ti-user fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-medium">{{ $user->full_name }}</div>
                                                <small class="text-muted">{{ $user->email }}</small>
                                                <div class="text-muted small">{{ $user->created_at->diffForHumans() }}</div>
                                            </div>
                                            <div>
                                                <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($user->status ?? 'pending') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center text-muted py-3">No recent users found</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: row-2 -->
            </div>
        </div>
@endsection

@section('modals')
<div class="modal fade" id="successModal" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-body text-center p-2">
					 <img src="{{asset('admin_assets/images/check.gif')}}" class="animatedIcons" style="height: 130px"  alt="Approve Action" >
					<div class="mt-2">
						<h4 class="mb-3">Attendence Marked Successfully</h4>
						<p class="text-muted mb-4">Attendee Marked as present successfully.</p>
						<div class="hstack gap-2 justify-content-center">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
							{{-- <a href="javascript:void(0);" class="btn btn-danger">Confirm</a> --}}
						</div>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->


<div class="modal fade" id="errorModal" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-body text-center p-2">
					 <img src="{{asset('admin_assets/images/cancel.gif')}}" class="animatedIcons" style="height: 130px"  alt="Approve Action" >
					<div class="mt-2">
						<h4 class="mb-3">Something Went Wrong</h4>
						<p class="text-muted mb-4"><b>{{session('error')}}</b></p>
						<div class="hstack gap-2 justify-content-center">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
							{{-- <a href="javascript:void(0);" class="btn btn-danger">Confirm</a> --}}
						</div>
					</div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
@endsection

@section('custom-js')
@if(session('success'))
<script>
    $(document).ready(function() {
        $('#successModal').modal('show');
    });
</script>
 @endif

 @if(session('error'))
<script>
    $(document).ready(function() {
        $('#errorModal').modal('show');
    });
</script>
 @endif
@endsection