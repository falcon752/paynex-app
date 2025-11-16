@extends('public.layout')
@section('title', 'Transfer | PAYNEX')
@section('content')
<section class="Dashboard">
  <div class="container-fluid">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
      <div class="d-flex justify-content-between align-items-center">
        <div class="dashboard-title">
          <h1>Transfer Funds</h1>
        </div>
        <div class="user-profile">
          <div class="user-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
        </div>
      </div>
    </div>

<!-- Transfer Section -->
<div class="row g-4 mb-4">
  <div class="col-lg-6">
    <div class="convert-section"> <!-- Reusing convert-section class for styling -->
      <div class="section-header">
        <h3>Transfer</h3>
      </div>
      <form id="transferForm">
        <div class="currency-selectors">
          <div class="selector-group">
            <label>From</label>
            <select class="currency-select" name="from_currency" id="fromCurrency">
              <option value="USD">USD</option>
              <option value="USDC">USDC</option>
            </select>
          </div>
          <div class="selector-group">
            <label>To</label>
            <select class="currency-select" name="to_currency" id="toCurrency">
              <option value="USD">USD</option>
              <option value="USDC">USDC</option>
            </select>
          </div>
        </div>

        <div class="amount-input-group">
          <input type="number" name="amount" class="amount-input" id="transferAmount" placeholder="0.00" step="0.01">
        </div>

        <div class="amount-input-group">
          <input type="text" name="recipient" class="amount-input" id="recipient" placeholder="Recipient Wallet / External Address">
        </div>

        <button type="button" class="convert-btn" id="confirmTransferBtn">Confirm Transfer</button>
      </form>
    </div>
  </div>

  <!-- Status/Info Section -->
  <div class="col-lg-6">
    <div class="status-section">
      <div class="lead-bank-logo">
        <div class="logo-circle">
          <span class="logo-text">T</span>
        </div>
        <span class="bank-name">Transfer Info</span>
      </div>
      <div class="status-messages">
        <div class="status-item">
          <i class="fa-solid fa-info status-icon"></i>
          <span>Ensure recipient details are correct before transfer.</span>
        </div>
        <div class="status-item">
          <i class="fa-solid fa-clock status-icon"></i>
          <span>Internal transfers are instant. External transfers may take 1–3 business days.</span>
        </div>
      </div>
    </div>
  </div>
</div>


    <!-- Recent Transfers -->
<!-- Recent Transactions -->
<div class="row">
    <div class="col-12">
        <div class="transactions-section">
            <div class="section-header">
                <h3>Recent Transactions</h3>
            </div>
            <div class="transactions-table">
                @php
                    // Ensure $transactions is always iterable
                    $transactions = $transactions ?? collect();
                @endphp

                @if($kycVerification && $kycVerification->status === 'approved' && $transactions->isNotEmpty())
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
                                    <td>{{ $tx->to_address ?? $tx->wallet->currency ?? 'N/A' }}</td>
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
                        No transactions available. Complete your KYC/KYB verification to start transacting.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>


  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('confirmTransferBtn');

    btn.addEventListener('click', function() {
        const fromCurrency = document.getElementById('fromCurrency').value;
        const toCurrency = document.getElementById('toCurrency').value;
        const amount = parseFloat(document.getElementById('transferAmount').value);
        const recipient = document.getElementById('recipient').value;

        if (!amount || amount <= 0) {
            alert("Enter a valid amount");
            return;
        }
        if (!recipient) {
            alert("Enter a recipient address");
            return;
        }

        fetch('{{ route("transfer.internal") }}', {

            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
body: JSON.stringify({
    from_currency: fromCurrency,
    to_currency: toCurrency,
    amount: amount,
    recipient: recipient // wallet_address pasted here
})


        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Transfer successful!");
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
