@extends('public.layout')
@section('title', 'Dashboard | PAYNEX')
@section('content')
<!-- ======== Dashboard Section ======== -->
<section class="Dashboard">
  <div class="container-fluid">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
      <div class="d-flex justify-content-between align-items-center">
        <div class="dashboard-title">
          <h1>Dashboard</h1>
        </div>
        <div class="user-profile">
          <div class="user-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Balance Cards -->
    <div class="row g-4 mb-4">
      <!-- USD Balance -->
      <div class="col-lg-6 col-md-6">
        <div class="balance-card">
          <div class="balance-header">
            <h3>USD Balance</h3>
          </div>
          <div class="balance-amount">
            @if($endorsementStatus === 'approved' && $hasWallet)
              <span class="amount">${{ number_format(optional($usdWallet)->balance ?? 0, 2) }}</span>
              <span class="status">Available</span>
            @elseif($endorsementStatus === 'approved' && !$hasWallet)
              <span class="amount">---</span>
              <span class="status">KYC approved, wallet creation pending</span>
            @elseif($endorsementStatus === 'pending')
              <span class="amount">---</span>
              <span class="status">Verification pending</span>
            @else
              <span class="amount">---</span>
              <span class="status">
                @if(!$hasWallet)
                  Complete verification or create wallet to see balances
                @else
                  Complete verification to own a wallet
                @endif
              </span>
            @endif
          </div>
          <div class="balance-action">
            @if($endorsementStatus === 'approved' && $hasWallet)
              <a href="{{ route('transfer') }}" class="action-btn">Transfer/Withdraw</a>
            @elseif($endorsementStatus === 'approved' && !$hasWallet)
              <button class="action-btn" disabled>Wallet Pending</button>
            @elseif($endorsementStatus === 'pending')
              <a href="{{ route('kyc.redirect') }}" class="action-btn" target="_blank">Verify Now</a>
            @else
              <a href="{{ route('kyc.redirect') }}" class="action-btn" target="_blank">Verify Now</a>
            @endif
          </div>
        </div>
      </div>

      <!-- USDC Balance -->
      <div class="col-lg-6 col-md-6">
        <div class="balance-card">
          <div class="balance-header">
            <h3>USDC Balance</h3>
          </div>
          <div class="balance-amount">
            @if($endorsementStatus === 'approved' && $hasWallet)
              <span class="amount">${{ number_format(optional($usdcWallet)->balance ?? 0, 2) }}</span>
              <span class="status">Available</span>
            @elseif($endorsementStatus === 'approved' && !$hasWallet)
              <span class="amount">---</span>
              <span class="status">KYC approved, wallet creation pending</span>
            @elseif($endorsementStatus === 'pending')
              <span class="amount">---</span>
              <span class="status">Verification pending</span>
            @else
              <span class="amount">---</span>
              <span class="status">
                @if(!$hasWallet)
                  Complete verification or create wallet to see balances
                @else
                  Complete verification to own a wallet
                @endif
              </span>
            @endif
          </div>
          <div class="balance-action">
            @if($endorsementStatus === 'approved' && $hasWallet)
              <a href="{{ route('transfer') }}" class="action-btn">Transfer/Withdraw</a>
            @elseif($endorsementStatus === 'approved' && !$hasWallet)
              <button class="action-btn" disabled>Wallet Pending</button>
            @elseif($endorsementStatus === 'pending')
              <a href="{{ route('kyc.redirect') }}" class="action-btn" target="_blank">Verify Now</a>
            @else
              <a href="{{ route('kyc.redirect') }}" class="action-btn" target="_blank">Verify Now</a>
            @endif
          </div>
        </div>
      </div>

      <!-- NGN Balance -->
      <!-- <div class="col-lg-4 col-md-6">
        <div class="balance-card">
          <div class="balance-header">
            <h3>NGN Balance</h3>
          </div>
          <div class="balance-amount">
            <span class="amount ngn-amount">₦2,305,000.00</span>
            <span class="status">Available</span>
          </div>
          <div class="balance-action">
            <button class="action-btn">Withdraw</button>
          </div>
        </div>
      </div> -->
    </div>

    <!-- KYC Verification Status Card -->
    <div class="row g-4 mb-4">
      <div class="col-12">
        <div class="kyc-status-card">
          <div class="kyc-header">
            <div class="kyc-title">
              <h3>KYC/KYB Verification Status</h3>
              <p>Complete your identity verification to access all PAYNEX features</p>
            </div>
            <div class="kyc-action">
              <a href="{{ route('kyc.redirect') }}" class="kyc-btn" target="_blank">
                  <i class="fa-solid fa-shield-check"></i>
                  @if($endorsementStatus === 'approved') <!-- Update here -->
                      View Status
                  @elseif($endorsementStatus === 'pending') <!-- Update here -->
                      Verification Pending
                  @else
                      Complete Verification
                  @endif
              </a>
            </div>
          </div>
          <div class="kyc-status">
            @if($endorsementStatus === 'approved') <!-- Update here -->
              <div class="status-info">
                <div class="status-badge success">
                  <i class="fa-solid fa-check-circle"></i>
                  Verified via Bridge
                </div>
                <div class="status-details">
                  <p>Your identity verification has been completed via Bridge.</p>
                </div>
              </div>
            @elseif($endorsementStatus === 'pending') <!-- Update here -->
              <div class="status-info">
                <div class="status-badge warning">
                  <i class="fa-solid fa-exclamation-triangle"></i>
                  Pending Verification
                </div>
                <div class="status-details">
                  <p>Your verification is currently pending. You will be notified once approved.</p>
                </div>
              </div>
            @else
              <div class="status-info">
                <div class="status-badge warning">
                  <i class="fa-solid fa-exclamation-triangle"></i>
                  Not Started
                </div>
                <div class="status-details">
                  <p>You haven't started your verification process yet.</p>
                  <p>Complete KYC/KYB verification to unlock all features and higher transaction limits.</p>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Convert and Status Section -->
    <div class="row g-4 mb-4">
      <!-- Convert Section -->
      <div class="col-lg-6">
        <div class="convert-section">
          <div class="section-header">
            <h3>Convert</h3>
          </div>
          <div class="convert-form">
            <div class="currency-selectors">
              <div class="selector-group">
                <label>From</label>
                <select class="currency-select" id="fromCurrency" name="from_currency">
                  <option value="USD">USD</option>
                  <option value="USDC">USDC</option>
                  <!-- <option value="NGN">NGN</option> -->
                </select>
              </div>
              <div class="selector-group">
                <label>To</label>
                <select class="currency-select" id="toCurrency" name="to_currency">
                  <option value="USDC">USDC</option>
                  <option value="USD">USD</option>
                  <!-- <option value="NGN">NGN</option> -->
                </select>
              </div>
            </div>
            <div class="amount-input-group">
              <input type="number" class="amount-input" id="convertAmount" placeholder="0.00" step="0.01">
              <button class="preview-btn" id="previewRateBtn">Preview Rate</button>
            </div>
            <button class="convert-btn" id="confirmConvertBtn">Confirm Conversion</button>
          </div>
        </div>
      </div>

      <!-- Status Section -->
      <div class="col-lg-6">
        <div class="status-section">
          <div class="lead-bank-logo">
            <div class="logo-circle">
              <span class="logo-text">L</span>
            </div>
            <span class="bank-name">Lead Bank</span>
          </div>
          <div class="status-messages">
            <div class="status-item">
              <i class="fa-solid fa-check status-icon"></i>
              <span>Verification approved</span>
            </div>
            <div class="status-item">
              <i class="fa-solid fa-check status-icon"></i>
              <span>Conversion successful</span>
            </div>
          </div>
          <div class="verification-info">
            <span>VerifiPureig by</span>
            <div class="verification-logo">
              <span class="verification-text">S</span>
              <span class="verification-name">Lead Bank</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row">
      <div class="col-12">
        <div class="transactions-table">
            @if($endorsementStatus === 'approved' && $hasWallet && count($transactions) > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $tx)
                        <tr>
                            <td>{{ $tx->created_at->format('d M Y') }}</td>
                            <td>{{ ucfirst($tx->type) }}</td>
                            <td>{{ $tx->from_address ?? 'External' }}</td>
                            <td>{{ $tx->to_address ?? $tx->wallet->currency }}</td>
                            <td>{{ $tx->currency }} {{ number_format($tx->amount, 2) }}</td>
                            <td>
                                <span class="status-badge {{ $tx->status }}">{{ ucfirst($tx->status) }}</span>
                                <span class="status-dot">•</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center p-4">
                    @if(!$hasWallet)
                        You don't have a wallet yet. Complete verification to create your wallet.
                    @else
                        No transactions found.
                    @endif
                </p>
            @endif
        </div>
      </div>
    </div>


    <!-- Footer Disclaimer -->
    <div class="dashboard-footer">
      <p>Paynex provides financial technology services. Banking and crypto transactions are offered by licensed partners. Paynex is not a bank.</p>
    </div>
  </div>
</section>
<!-- ======== End of Dashboard Section ======== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('confirmConvertBtn');

    btn.addEventListener('click', function() {
        const fromCurrency = document.getElementById('fromCurrency').value;
        const toCurrency = document.getElementById('toCurrency').value;
        const amount = parseFloat(document.getElementById('convertAmount').value);

        if (!amount || amount <= 0) {
            alert("Enter a valid amount");
            return;
        }

        fetch('{{ route("wallet.convert") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                from_currency: fromCurrency,
                to_currency: toCurrency,
                amount: amount
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Conversion successful!");
                location.reload();
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(err => console.error(err));
    });
});
</script>
@endsection


@section('custom-css')
<style>
.Dashboard {
  background: #1a1a1a;
  min-height: 100vh;
  padding: 20px;
  color: #fff;
}

/* Dashboard Header */
.dashboard-header {
  margin-bottom: 30px;
  padding: 20px 0;
}

.dashboard-title h1 {
  color: #fff;
  font-size: 2rem;
  font-weight: 600;
  margin: 0;
}

.user-profile {
  display: flex;
  align-items: center;
}

.user-avatar {
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 1.2rem;
}

/* Balance Cards */
.balance-card {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 20px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.balance-header h3 {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.9rem;
  font-weight: 500;
  margin: 0 0 15px 0;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.balance-amount {
  margin-bottom: 20px;
}

.balance-amount .amount {
  display: block;
  color: #fff;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 5px;
}

.balance-amount .ngn-amount {
  color: #8176FF;
}

.balance-amount .status {
  color: rgba(255, 255, 255, 0.6);
  font-size: 0.85rem;
}

.action-btn {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.action-btn:hover {
  background: rgba(255, 255, 255, 0.15);
}

/* Convert Section */
.convert-section {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 25px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.section-header h3 {
  color: #fff;
  font-size: 1.2rem;
  font-weight: 600;
  margin: 0 0 20px 0;
}

.currency-selectors {
  display: flex;
  gap: 15px;
  margin-bottom: 20px;
}

.selector-group {
  flex: 1;
}

.selector-group label {
  display: block;
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.85rem;
  margin-bottom: 8px;
}

.currency-select {
  width: 100%;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  padding: 10px 12px;
  color: #fff;
  font-size: 0.9rem;
}

.currency-select:focus {
  outline: none;
  border-color: #8176FF;
}

.amount-input-group {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.amount-input {
  flex: 1;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  padding: 12px;
  color: #fff;
  font-size: 1rem;
}

.amount-input:focus {
  outline: none;
  border-color: #8176FF;
}

.amount-input::placeholder {
  color: rgba(255, 255, 255, 0.5);
}

.preview-btn {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: #fff;
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
}

.convert-btn {
  width: 100%;
  background: #8176FF;
  border: none;
  color: #fff;
  padding: 12px 20px;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.convert-btn:hover {
  background: #6B5CE6;
}

/* Status Section */
.status-section {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 25px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.lead-bank-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 25px;
}

.logo-circle {
  width: 40px;
  height: 40px;
  background: #8176FF;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 700;
  font-size: 1.2rem;
}

.bank-name {
  color: #fff;
  font-weight: 600;
  font-size: 1.1rem;
}

.status-messages {
  margin-bottom: 25px;
}

.status-item {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 10px;
}

.status-icon {
  color: #8176FF;
  font-size: 1rem;
}

.status-item span {
  color: #fff;
  font-size: 0.9rem;
}

.verification-info {
  display: flex;
  align-items: center;
  gap: 8px;
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.85rem;
}

.verification-logo {
  display: flex;
  align-items: center;
  gap: 6px;
}

.verification-text {
  background: #8176FF;
  color: #fff;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.8rem;
  font-weight: 700;
}

.verification-name {
  color: #8176FF;
  font-weight: 600;
}

/* Transactions Section */
.transactions-section {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 25px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.transactions-table {
  overflow-x: auto;
}

.table {
  width: 100%;
  color: #fff;
  border-collapse: collapse;
}

.table th {
  background: rgba(255, 255, 255, 0.05);
  color: rgba(255, 255, 255, 0.8);
  font-weight: 600;
  font-size: 0.85rem;
  padding: 15px 12px;
  text-align: left;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.table td {
  padding: 15px 12px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  font-size: 0.9rem;
}

.status-badge {
  background: rgba(129, 118, 255, 0.1);
  color: #8176FF;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 0.8rem;
  font-weight: 500;
  margin-right: 8px;
}

.status-dot {
  color: #8176FF;
  font-size: 1.2rem;
}

/* KYC Status Card */
.kyc-status-card {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 25px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.kyc-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.kyc-title h3 {
  color: #fff;
  font-size: 1.2rem;
  font-weight: 600;
  margin: 0 0 5px 0;
}

.kyc-title p {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.9rem;
  margin: 0;
}

.kyc-btn {
  background: #8176FF;
  color: #fff;
  padding: 10px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
}

.kyc-btn:hover {
  background: #6B5CE6;
  color: #fff;
  text-decoration: none;
}

.kyc-status {
  display: flex;
  align-items: center;
  gap: 20px;
}

.status-info {
  display: flex;
  align-items: center;
  gap: 20px;
  flex: 1;
}

.status-badge {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.9rem;
  white-space: nowrap;
}

.status-badge.warning {
  background: rgba(255, 193, 7, 0.1);
  color: #ffc107;
  border: 1px solid rgba(255, 193, 7, 0.2);
}

.status-badge.success {
  background: rgba(40, 167, 69, 0.1);
  color: #28a745;
  border: 1px solid rgba(40, 167, 69, 0.2);
}

.status-badge.danger {
  background: rgba(220, 53, 69, 0.1);
  color: #dc3545;
  border: 1px solid rgba(220, 53, 69, 0.2);
}

.status-badge.info {
  background: rgba(23, 162, 184, 0.1);
  color: #17a2b8;
  border: 1px solid rgba(23, 162, 184, 0.2);
}

.status-details {
  flex: 1;
}

.status-details p {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.9rem;
  margin: 0 0 5px 0;
}

.status-details p:last-child {
  margin-bottom: 0;
}

.status-details strong {
  color: #fff;
}

/* Dashboard Footer */
.dashboard-footer {
  margin-top: 30px;
  padding: 20px 0;
  text-align: center;
}

.dashboard-footer p {
  color: rgba(255, 255, 255, 0.6);
  font-size: 0.85rem;
  margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
  .Dashboard {
    padding: 15px;
  }
  
  .currency-selectors {
    flex-direction: column;
  }
  
  .amount-input-group {
    flex-direction: column;
  }
  
  .balance-amount .amount {
    font-size: 1.5rem;
  }
  
  .transactions-table {
    font-size: 0.8rem;
  }
  
  .table th,
  .table td {
    padding: 10px 8px;
  }
  
  .kyc-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
  }
  
  .kyc-status {
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
  }
  
  .status-info {
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
  }
  
  .kyc-btn {
    width: 100%;
    justify-content: center;
  }
}
</style>
@endsection
