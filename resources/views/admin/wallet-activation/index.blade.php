@extends('admin.layout.index')
@section('title', 'Wallet Activation | PAYNEX Admin')

@section('content')
<div class="main-content app-content">
    <div class="container-fluid">

        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
                <p class="fw-semibold fs-18 mb-0">Wallet Activation</p>
                <span class="fs-13 text-muted">Approve Bridge-verified users for wallet creation</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-check-line me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card custom-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Users Pending Wallet Activation</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Base Endorsement</th>
                                <th>Wallets</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge {{ $user->base_endorsement === 'approved' ? 'bg-success' : 'bg-warning' }}">
                                            {{ ucfirst($user->base_endorsement) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->wallet_count }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.wallet.activation.activate', $user->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Activate Wallets
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-shield-check-line fs-48 mb-3 d-block"></i>
                                            No users pending wallet activation
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Deactivate Wallets Section --}}
<div class="card custom-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Users With Active Wallets</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Base Endorsement</th>
                        <th>Wallets</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usersWithWallets as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->base_endorsement === 'approved' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($user->base_endorsement) }}
                                </span>
                            </td>
                            <td>{{ $user->wallet_count }}</td>
                            <td>
                                <form method="POST" action="#">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-danger">
                                        Deactivate Wallets
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="ri-lock-line fs-48 mb-3 d-block"></i>
                                    No users with active wallets
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


    </div>
</div>
@endsection
