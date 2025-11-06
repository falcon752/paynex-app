@extends('public.layout')
@section('title', 'Settings | PAYNEX')
@section('content')
<!-- ======== Settings Section ======== -->
<section class="Settings">
  <div class="container-fluid">
    <!-- Settings Header -->
    <div class="settings-header">
      <div class="d-flex justify-content-between align-items-center">
        <div class="settings-title">
          <h1>Settings</h1>
          <p>Manage your account preferences and security settings</p>
        </div>
        <div class="settings-icon">
          <i class="fa-solid fa-cog"></i>
        </div>
      </div>
    </div>

    <!-- Settings Content -->
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="settings-card">
          <div class="card-header">
            <h3>Change Password</h3>
            <p>Update your password to keep your account secure</p>
          </div>
          <div class="card-content">
            @if(session('success'))
              <div class="alert alert-success">
                <i class="fa-solid fa-check-circle"></i>
                {{ session('success') }}
              </div>
            @endif

            <form method="POST" action="{{ route('settings.update') }}">
              @csrf
              <div class="form-group">
                <label for="current_password">Current Password</label>
                <div class="input-group">
                  <i class="fa-solid fa-lock"></i>
                  <input type="password" id="current_password" name="current_password" class="form-control" 
                         placeholder="Enter your current password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('current_password')">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
                @error('current_password')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="new_password">New Password</label>
                <div class="input-group">
                  <i class="fa-solid fa-lock"></i>
                  <input type="password" id="new_password" name="new_password" class="form-control" 
                         placeholder="Enter your new password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('new_password')">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
                @error('new_password')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password</label>
                <div class="input-group">
                  <i class="fa-solid fa-lock"></i>
                  <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" 
                         placeholder="Confirm your new password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('new_password_confirmation')">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
              </div>

              <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-save"></i>
                  Update Password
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
    </div>
  </div>
</section>
<!-- ======== End of Settings Section ======== -->
@endsection

@section('custom-css')
<style>
.Settings {
  background: #1a1a1a;
  min-height: 100vh;
  padding: 20px;
  color: #fff;
}

/* Settings Header */
.settings-header {
  margin-bottom: 30px;
  padding: 20px 0;
}

.settings-title h1 {
  color: #fff;
  font-size: 2rem;
  font-weight: 600;
  margin: 0 0 5px 0;
}

.settings-title p {
  color: rgba(255, 255, 255, 0.7);
  font-size: 1rem;
  margin: 0;
}

.settings-icon {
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

/* Settings Cards */
.settings-card {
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

.password-toggle {
  position: absolute;
  right: 15px;
  background: none;
  border: none;
  color: rgba(255, 255, 255, 0.5);
  cursor: pointer;
  z-index: 2;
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


/* Responsive Design */
@media (max-width: 768px) {
  .Settings {
    padding: 15px;
  }
  
  .settings-header {
    flex-direction: column;
    gap: 20px;
    text-align: center;
  }
  
  .form-actions {
    flex-direction: column;
  }
}
</style>
@endsection

@section('custom-scripts')
<script>
// Password toggle functionality
function togglePassword(inputId) {
  const input = document.getElementById(inputId);
  const toggle = input.nextElementSibling;
  const icon = toggle.querySelector('i');
  
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}
</script>
@endsection
