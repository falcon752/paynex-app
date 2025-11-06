@extends('public.layout')
@section('title', 'Profile | PAYNEX')
@section('content')
<!-- ======== Profile Section ======== -->
<section class="Profile">
  <div class="container-fluid">
    <!-- Profile Header -->
    <div class="profile-header">
      <div class="d-flex justify-content-between align-items-center">
        <div class="profile-title">
          <h1>Profile</h1>
          <p>Manage your personal information and account details</p>
        </div>
        <div class="profile-avatar">
          <div class="avatar-circle">
            <i class="fa-solid fa-user"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Profile Content -->
    <div class="row g-4">
      <!-- Profile Information -->
      <div class="col-lg-8">
        <div class="profile-card">
          <div class="card-header">
            <h3>Personal Information</h3>
            <p>Update your personal details and contact information</p>
          </div>
          <div class="card-content">
            @if(session('success'))
              <div class="alert alert-success">
                <i class="fa-solid fa-check-circle"></i>
                {{ session('success') }}
              </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
              @csrf
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="first_name">First Name</label>
                    <div class="input-group">
                      <i class="fa-solid fa-user"></i>
                      <input type="text" id="first_name" name="first_name" class="form-control" 
                             value="{{ old('first_name', Auth::user()->first_name) }}" required>
                    </div>
                    @error('first_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <div class="input-group">
                      <i class="fa-solid fa-user"></i>
                      <input type="text" id="last_name" name="last_name" class="form-control" 
                             value="{{ old('last_name', Auth::user()->last_name) }}" required>
                    </div>
                    @error('last_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                  <i class="fa-solid fa-envelope"></i>
                  <input type="email" id="email" name="email" class="form-control" 
                         value="{{ old('email', Auth::user()->email) }}" required>
                </div>
                @error('email')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="company_name">Company Name</label>
                <div class="input-group">
                  <i class="fa-solid fa-building"></i>
                  <input type="text" id="company_name" name="company_name" class="form-control" 
                         value="{{ old('company_name', Auth::user()->company_name) }}" required>
                </div>
                @error('company_name')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-save"></i>
                  Update Profile
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline">
                  <i class="fa-solid fa-arrow-left"></i>
                  Back to Dashboard
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Account Information -->
      <div class="col-lg-4">
        <div class="profile-card">
          <div class="card-header">
            <h3>Account Information</h3>
            <p>Your account details and status</p>
          </div>
          <div class="card-content">
            <div class="account-info">
              <div class="info-item">
                <span class="label">Account ID</span>
                <span class="value">#{{ Auth::user()->id }}</span>
              </div>
              <div class="info-item">
                <span class="label">Member Since</span>
                <span class="value">{{ Auth::user()->created_at->format('M d, Y') }}</span>
              </div>
              <div class="info-item">
                <span class="label">Last Updated</span>
                <span class="value">{{ Auth::user()->updated_at->format('M d, Y') }}</span>
              </div>
              <div class="info-item">
                <span class="label">Account Status</span>
                <span class="status-badge active">Active</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="profile-card mt-4">
          <div class="card-header">
            <h3>Quick Actions</h3>
          </div>
          <div class="card-content">
            <div class="quick-actions">
              <a href="{{ route('settings') }}" class="action-btn">
                <i class="fa-solid fa-cog"></i>
                <span>Account Settings</span>
              </a>
              <a href="{{ route('dashboard') }}" class="action-btn">
                <i class="fa-solid fa-tachometer-alt"></i>
                <span>Dashboard</span>
              </a>
              <a href="#" class="action-btn">
                <i class="fa-solid fa-download"></i>
                <span>Download Data</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of Profile Section ======== -->
@endsection

@section('custom-css')
<style>
.Profile {
  background: #1a1a1a;
  min-height: 100vh;
  padding: 20px;
  color: #fff;
}

/* Profile Header */
.profile-header {
  margin-bottom: 30px;
  padding: 20px 0;
}

.profile-title h1 {
  color: #fff;
  font-size: 2rem;
  font-weight: 600;
  margin: 0 0 5px 0;
}

.profile-title p {
  color: rgba(255, 255, 255, 0.7);
  font-size: 1rem;
  margin: 0;
}

.profile-avatar {
  display: flex;
  align-items: center;
}

.avatar-circle {
  width: 60px;
  height: 60px;
  background: rgba(129, 118, 255, 0.1);
  border: 2px solid #8176FF;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #8176FF;
  font-size: 1.5rem;
}

/* Profile Cards */
.profile-card {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.card-header {
  padding: 25px 30px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.card-header h3 {
  color: #fff;
  font-size: 1.5rem;
  font-weight: 600;
  margin: 0 0 5px 0;
}

.card-header p {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.9rem;
  margin: 0;
}

.card-content {
  padding: 30px;
}

/* Form Styles */
.form-group {
  margin-bottom: 20px;
}

.form-group label {
  color: #fff;
  font-weight: 600;
  margin-bottom: 8px;
  display: block;
}

.input-group {
  position: relative;
  display: flex;
  align-items: center;
}

.input-group i {
  position: absolute;
  left: 15px;
  color: rgba(255, 255, 255, 0.5);
  z-index: 2;
}

.input-group .form-control {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  padding: 12px 15px 12px 45px;
  color: #fff;
  font-size: 1rem;
  transition: all 0.3s ease;
  width: 100%;
}

.input-group .form-control:focus {
  background: rgba(255, 255, 255, 0.15);
  border-color: #8176FF;
  box-shadow: 0 0 0 3px rgba(129, 118, 255, 0.1);
  outline: none;
}

.input-group .form-control::placeholder {
  color: rgba(255, 255, 255, 0.5);
}

.error-message {
  color: #ff6b6b;
  font-size: 0.85rem;
  margin-top: 5px;
  display: block;
}

/* Alert Styles */
.alert {
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.alert-success {
  background: rgba(0, 212, 170, 0.1);
  border: 1px solid rgba(0, 212, 170, 0.2);
  color: #00d4aa;
}

/* Form Actions */
.form-actions {
  display: flex;
  gap: 15px;
  margin-top: 30px;
}

.btn {
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
  font-size: 0.9rem;
}

.btn-primary {
  background: #8176FF;
  color: #fff;
}

.btn-primary:hover {
  background: #6B5CE6;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(129, 118, 255, 0.4);
}

.btn-outline {
  background: transparent;
  color: #8176FF;
  border: 1px solid #8176FF;
}

.btn-outline:hover {
  background: #8176FF;
  color: #fff;
}

/* Account Information */
.account-info {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.info-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.info-item:last-child {
  border-bottom: none;
}

.info-item .label {
  color: rgba(255, 255, 255, 0.7);
  font-weight: 500;
}

.info-item .value {
  color: #fff;
  font-weight: 600;
}

.status-badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 500;
}

.status-badge.active {
  background: rgba(0, 212, 170, 0.1);
  color: #00d4aa;
}

/* Quick Actions */
.quick-actions {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.action-btn {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 15px 20px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 8px;
  color: #fff;
  text-decoration: none;
  transition: all 0.3s ease;
}

.action-btn:hover {
  background: rgba(255, 255, 255, 0.1);
  border-color: #8176FF;
  color: #8176FF;
  transform: translateY(-2px);
}

.action-btn i {
  font-size: 1.1rem;
  width: 20px;
  text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
  .Profile {
    padding: 15px;
  }
  
  .profile-header {
    flex-direction: column;
    gap: 20px;
    text-align: center;
  }
  
  .form-actions {
    flex-direction: column;
  }
  
  .info-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 5px;
  }
}
</style>
@endsection
