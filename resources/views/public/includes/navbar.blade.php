<header>
    <nav class="container navbar navbar-expand-lg">
      <div class="container-fluid">
        <!-- site logo -->
        <a class="nav-logo p-0" href="{{ url('/') }}">
          <figure>
            <img src="{{ asset('assets/myimages/logo.png') }}" alt="Header_logo" style="background: #fff;
    height: 35px;
    border-radius: 5px;
    padding: 6px;">
          </figure>
        </a>
        <!-- navigation bar menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
          <ul
            class="navbar-nav d-flex justify-content-center align-items-center gap-lg-3 gap-md-2 gap-sm-2 gap-2 mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('features') ? 'active' : '' }}" href="{{ route('features') }}">Features</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('api') ? 'active' : '' }}" href="#">API</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('home') && request()->get('section') == 'pricing' ? 'active' : '' }}" href="{{ route('home') }}#pricing">Pricing</a>
              </li>
          </ul>
          <div class="d-flex justify-content-center align-items-center">
            <div class="search-icon" style="visibility: hidden;">
              <form class="d-flex" role="search">
                <i class="fa-solid fa-magnifying-glass d-flex align-items-center"></i>
                <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search"
                  name="HomeSearch">
              </form>
            </div>
            
            @auth
              <!-- Logged in user dropdown -->
              <div class="user-dropdown">
                <div class="dropdown">
                  <button class="dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar">
                      <i class="fa-solid fa-user"></i>
                    </div>
                    <span class="user-name">{{ Auth::user()->first_name }}</span>
                    <i class="fa-solid fa-chevron-down"></i>
                  </button>
                  <ul class="dropdown-menu" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                      <i class="fa-solid fa-tachometer-alt"></i> Dashboard
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('profile') }}">
                      <i class="fa-solid fa-user"></i> Profile
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('kyc') }}">
                      <i class="fa-solid fa-shield-check"></i> KYC/KYB Verification
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('settings') }}">
                      <i class="fa-solid fa-cog"></i> Settings
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                      <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="dropdown-item logout-btn">
                          <i class="fa-solid fa-sign-out-alt"></i> Logout
                        </button>
                      </form>
                    </li>
                  </ul>
                </div>
              </div>
            @else
              <!-- Not logged in - show sign in/sign up button -->
              <div class="header-btn">
                <a class="hover1" href="{{ route('auth') }}">Sign In / Sign Up</a>
              </div>
            @endauth
          </div>
        </div>
        <!-- navigation button -->
        <button class="open-aside" type="button" aria-label="Open Sidebar">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </nav>
    <!--===== aside navigation slidebar =====-->
    <div id="overlay" class="overlay"></div>
    <aside>
      <div id="mySidenav" class="right-sidbar">
        <div class="d-flex justify-content-between align-items-center ps-lg-2 mb-3">
          <figure class="navbar-brand mx-3"><a href="{{ url('/') }}"><img src="{{ asset('assets/myimages/logo.png') }}"
                alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;"></a>
          </figure>
          <button class="fa-solid fa-xmark" type="button" aria-label="Close Sidebar"></button>
        </div>
        <ul class="px-3">
          <li class="nav-item">
            <a class="active" aria-current="page" href="index.html">Home</a>
          </li>
          <li class="nav-item">
            <a href="features.html">Features</a>
          </li>
          <li class="nav-item">
            <a href="pricing.html">Pricing Plan</a>
          </li>
          <li class="nav-item">
            <a href="contact.html">Contact Us</a>
          </li>
        </ul>
      </div>
    </aside>
  </header>

<style>
/* User Dropdown Styles */
.user-dropdown {
  position: relative;
}

.dropdown-toggle {
  background: none;
  border: none;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 16px;
  border-radius: 8px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.dropdown-toggle:hover {
  background: rgba(255, 255, 255, 0.1);
}

.user-avatar {
  width: 32px;
  height: 32px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 0.9rem;
}

.user-name {
  color: #fff;
  font-weight: 500;
  font-size: 0.9rem;
}

.dropdown-toggle i.fa-chevron-down {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.8rem;
  transition: transform 0.3s ease;
}

.dropdown-toggle[aria-expanded="true"] i.fa-chevron-down {
  transform: rotate(180deg);
}

.dropdown-menu {
  background: rgba(26, 26, 26, 0.95);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 8px 0;
  margin-top: 8px;
  min-width: 200px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.dropdown-item {
  color: #fff;
  padding: 10px 16px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.9rem;
  transition: all 0.3s ease;
  border: none;
  background: none;
  width: 100%;
  text-align: left;
}

.dropdown-item:hover {
  background: rgba(129, 118, 255, 0.1);
  color: #8176FF;
}

.dropdown-item i {
  width: 16px;
  text-align: center;
  font-size: 0.8rem;
}

.dropdown-divider {
  border-color: rgba(255, 255, 255, 0.1);
  margin: 8px 0;
}

.logout-btn {
  color: #ff6b6b !important;
}

.logout-btn:hover {
  background: rgba(255, 107, 107, 0.1) !important;
  color: #ff6b6b !important;
}

/* Bootstrap dropdown positioning */
.dropdown-menu.show {
  display: block;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .user-name {
    display: none;
  }
  
  .dropdown-toggle {
    padding: 8px 12px;
  }
  
  .dropdown-menu {
    min-width: 180px;
  }
}
</style>