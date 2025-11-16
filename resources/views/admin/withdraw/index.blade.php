@extends('admin.layout.index')
@section('title', 'Platform Wallet Withdrawal')

@section('content')
<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-flex align-items-center justify-content-between page-header-breadcrumb flex-wrap gap-2">
            <div>
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin-dashboard') }}">Dashboards</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Platform Wallet Withdrawal</li>
                </ol>
                <h1 class="page-title fw-medium fs-18 mb-0">Platform Wallet Withdrawal</h1>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="btn-list">
                    <a href="{{ route('admin-dashboard') }}" class="btn btn-white btn-wave">
                        <i class="ri-arrow-left-line align-middle me-1 lh-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Withdrawal Card -->
        <div class="row">
            <div class="col-xl-6 mx-auto">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">Withdraw Funds from Platform Wallet</div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.platform.withdrawal.process') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="walletBalance" class="form-label">Current Wallet Balance</label>
        <input type="text" id="walletBalance" class="form-control" value="{{ number_format($platformWallet->balance ?? 0, 2) }} {{ $platformWallet->currency ?? 'USD' }}" readonly>
    </div>

    <div class="mb-3">
        <label for="amount" class="form-label">Amount to Withdraw</label>
        <input type="number" step="0.01" min="0" max="{{ $platformWallet->balance ?? 0 }}" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" placeholder="Enter amount in USD" required>
        @error('amount')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="toAddress" class="form-label">Destination Wallet / Bank Account</label>
        <input type="text" class="form-control @error('toAddress') is-invalid @enderror" id="toAddress" name="toAddress" placeholder="Enter external wallet or bank address" required>
        @error('toAddress')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-wave">
            <i class="ti ti-wallet me-1"></i> Withdraw Funds
        </button>
    </div>
</form>

                    </div>
                </div>

                <!-- Withdrawal History -->
                <div class="card custom-card mt-3">
                    <div class="card-header">
                        <div class="card-title">Recent Platform Withdrawals</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Reference</th>
                                        <th>Amount (USD)</th>
                                        <th>To Address</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentWithdrawals as $withdrawal)
                                    <tr>
                                        <td>{{ $withdrawal->reference }}</td>
                                        <td>{{ number_format($withdrawal->amount, 2) }}</td>
                                        <td>{{ $withdrawal->to_address }}</td>
                                        <td>
                                            @if($withdrawal->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($withdrawal->status === 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Failed</span>
                                            @endif
                                        </td>
                                        <td>{{ $withdrawal->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No withdrawals yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- End Withdrawal History -->

            </div>
        </div>

    </div>
</div>
@endsection

@section('custom-js')
@if(session('success'))
<script>
    $(document).ready(function() {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
        });
    });
</script>
@endif

@if(session('error'))
<script>
    $(document).ready(function() {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
        });
    });
</script>
@endif
@endsection
