@extends('public.layout')
@section('title', 'Sign In / Sign Up | PAYNEX')
@section('content')
<!-- ======== Auth Section ======== -->
<section class="Auth PadTopBottom">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <div class="auth-container">
          <!-- Auth Tabs -->
          <div class="auth-tabs">
            <div class="tab-buttons">
              <button class="tab-btn active" data-tab="signin">Sign In</button>
              <button class="tab-btn" data-tab="signup">Sign Up</button>
            </div>
          </div>

          <!-- Sign In Form -->
          <div class="auth-form active" id="signin-form">
            <div class="form-header">
              <h2>Welcome Back to <span>PAYNEX</span></h2>
              <p>Sign in to your account to continue managing your global payments</p>
            </div>
            
            <form class="auth-form-content" method="POST" action="{{ route('login') }}">
              @csrf
              <div class="form-group">
                <label for="signin-email">Email Address</label>
                <div class="input-group">
                  <i class="fa-solid fa-envelope"></i>
                  <input type="email" id="signin-email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                @error('email')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="signin-password">Password</label>
                <div class="input-group">
                  <i class="fa-solid fa-lock"></i>
                  <input type="password" id="signin-password" name="password" class="form-control" placeholder="Enter your password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('signin-password')">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
                @error('password')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-options">
                <div class="remember-me">
                  <input type="checkbox" id="remember" name="remember">
                  <label for="remember">Remember me</label>
                </div>
                <a href="#" class="forgot-password">Forgot Password?</a>
              </div>

              <button type="submit" class="auth-btn">
                <span>Sign In</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </form>

          </div>

          <!-- Sign Up Form -->
          <div class="auth-form" id="signup-form">
            <div class="form-header">
              <h2>Join <span>PAYNEX</span> Today</h2>
              <p>Create your account and start managing global payments with ease</p>
            </div>
            
            <form class="auth-form-content" method="POST" action="{{ route('register') }}">
              @csrf
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="signup-firstname">First Name</label>
                    <div class="input-group">
                      <i class="fa-solid fa-user"></i>
                      <input type="text" id="signup-firstname" name="first_name" class="form-control" placeholder="First name" required>
                    </div>
                    @error('first_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="signup-lastname">Last Name</label>
                    <div class="input-group">
                      <i class="fa-solid fa-user"></i>
                      <input type="text" id="signup-lastname" name="last_name" class="form-control" placeholder="Last name" required>
                    </div>
                    @error('last_name')
                      <span class="error-message">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="signup-email">Email Address</label>
                <div class="input-group">
                  <i class="fa-solid fa-envelope"></i>
                  <input type="email" id="signup-email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                @error('email')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="signup-company">Company Name</label>
                <div class="input-group">
                  <i class="fa-solid fa-building"></i>
                  <input type="text" id="signup-company" name="company_name" class="form-control" placeholder="Your company name" required>
                </div>
                @error('company_name')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label>User Type</label>
                <div class="user-type-group">
                  <label class="radio-label">
                    <input type="radio" name="user_type" value="individual" required
                      {{ old('user_type') === 'individual' ? 'checked' : '' }}> Individual
                  </label>
                  <label class="radio-label">
                    <input type="radio" name="user_type" value="business"
                      {{ old('user_type') === 'business' ? 'checked' : '' }}> Business
                  </label>
                </div>
                @error('user_type')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>


              <div class="form-group">
                <label for="signup-password">Password</label>
                <div class="input-group">
                  <i class="fa-solid fa-lock"></i>
                  <input type="password" id="signup-password" name="password" class="form-control" placeholder="Create a password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('signup-password')">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
                @error('password')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="signup-confirm-password">Confirm Password</label>
                <div class="input-group">
                  <i class="fa-solid fa-lock"></i>
                  <input type="password" id="signup-confirm-password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('signup-confirm-password')">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
              </div>

              <div class="form-group">
                <div class="terms-checkbox">
                  <input type="checkbox" id="terms" name="terms" required>
                  <label for="terms">I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a></label>
                </div>
                @error('terms')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>

              <button type="submit" class="auth-btn">
                <span>Create Account</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of Auth Section ======== -->
@endsection

@section('custom-css')
<style>
.Auth {
  background: linear-gradient(135deg, #0f1419 0%, #1a2332 100%);
  min-height: 100vh;
  display: flex;
  align-items: center;
}

.auth-container {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  padding: 40px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.auth-tabs {
  margin-bottom: 30px;
}

.tab-buttons {
  display: flex;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 4px;
  gap: 4px;
}

.tab-btn {
  flex: 1;
  padding: 12px 24px;
  background: transparent;
  border: none;
  color: rgba(255, 255, 255, 0.7);
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.3s ease;
  cursor: pointer;
}

.tab-btn.active {
  background: #8176FF;
  color: #000;
  box-shadow: 0 4px 12px rgba(0, 212, 170, 0.3);
}

.auth-form {
  display: none;
}

.auth-form.active {
  display: block;
}

.form-header {
  text-align: center;
  margin-bottom: 30px;
}

.form-header h2 {
  color: #fff;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 10px;
}

.form-header h2 span {
  color: #8176FF;
}

.form-header p {
  color: rgba(255, 255, 255, 0.7);
  font-size: 1rem;
}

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
  border-radius: 12px;
  padding: 15px 15px 15px 45px;
  color: #fff;
  font-size: 1rem;
  transition: all 0.3s ease;
}

.input-group .form-control:focus {
  background: rgba(255, 255, 255, 0.15);
  border-color: #8176FF;
  box-shadow: 0 0 0 3px rgba(0, 212, 170, 0.1);
  outline: none;
}

.input-group .form-control::placeholder {
  color: rgba(255, 255, 255, 0.5);
}



.user-type-group {
  display: flex;
  gap: 20px;
  margin-top: 10px;
}

.user-type-group input[type="radio"] {
  width: 20px;
  height: 20px;
  accent-color: #8176FF;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  cursor: pointer;
}

.user-type-group .radio-label {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #fff;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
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

.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.remember-me {
  display: flex;
  align-items: center;
  gap: 8px;
}

.remember-me input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: #8176FF;
}

.remember-me label {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.9rem;
  margin: 0;
}

.forgot-password {
  color: #8176FF;
  text-decoration: none;
  font-size: 0.9rem;
  transition: color 0.3s ease;
}

.forgot-password:hover {
  color: #6B5CE6;
}

.auth-btn {
  width: 100%;
  background: #8176FF;
  border: 2px solid #8176FF;
  border-radius: 12px;
  padding: 15px 24px;
  color: #fff;
  font-weight: 700;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  transition: all 0.3s ease;
  cursor: pointer;
  margin-bottom: 25px;
}

.auth-btn:hover {
  background: #6B5CE6;
  border-color: #6B5CE6;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(129, 118, 255, 0.4);
}


.terms-checkbox {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.terms-checkbox input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: #8176FF;
  margin-top: 2px;
}

.terms-checkbox label {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.9rem;
  line-height: 1.4;
  margin: 0;
}

.terms-link {
  color: #8176FF;
  text-decoration: none;
}

.terms-link:hover {
  text-decoration: underline;
}

.error-message {
  color: #ff6b6b;
  font-size: 0.85rem;
  margin-top: 5px;
  display: block;
}

@media (max-width: 768px) {
  .auth-container {
    padding: 30px 20px;
    margin: 20px;
  }
  
  .form-header h2 {
    font-size: 1.5rem;
  }
  
  .social-auth {
    flex-direction: column;
  }
  
  .form-options {
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
  }
}
</style>
@endsection

@section('custom-scripts')
<script>
// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
  const tabButtons = document.querySelectorAll('.tab-btn');
  const authForms = document.querySelectorAll('.auth-form');

  tabButtons.forEach(button => {
    button.addEventListener('click', function() {
      const targetTab = this.getAttribute('data-tab');
      
      // Remove active class from all buttons and forms
      tabButtons.forEach(btn => btn.classList.remove('active'));
      authForms.forEach(form => form.classList.remove('active'));
      
      // Add active class to clicked button and corresponding form
      this.classList.add('active');
      document.getElementById(targetTab + '-form').classList.add('active');
    });
  });
});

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

// Form validation
document.addEventListener('DOMContentLoaded', function() {
  const forms = document.querySelectorAll('.auth-form-content');
  
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      const password = form.querySelector('input[name="password"]');
      const confirmPassword = form.querySelector('input[name="password_confirmation"]');
      
      if (confirmPassword && password.value !== confirmPassword.value) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
      }
    });
  });
});
</script>
@endsection
