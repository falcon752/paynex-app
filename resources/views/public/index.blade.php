@extends('public.layout')
@section('title', 'Home | Paynex')
@section('content')
<!-- ======== 1.1. Hero Section ========  -->
<section class="Hero PadTopBottom">
  <div class="container">
    <div class="row gy-lg-0 gy-4">
      <div class="col-12 col-md-6" data-aos="fade-up">
        <div class="position-relative h-100">
          <figure class="d-flex align-items-center h-100 MovingAnimation">
            <img src="{{ asset('assets/images/index/Mobile-Mockup.webp') }}" alt="mockup" class="w-100">
          </figure>
          <figure class="position-absolute MovingAnimationIcon">
            <img src="{{ asset('assets/images/icons/graph-cones.webp') }}" alt="graph" class="w-100">
          </figure>
          <figure class="position-absolute MovingAnimationIcon">
            <img src="{{ asset('assets/images/icons/dollor.webp') }}" alt="dollor" class="h-100">
          </figure>
          <figure class="position-absolute MovingAnimationIcon">
            <img src="{{ asset('assets/images/icons/cardpay.webp') }}" alt="cardpay" class="w-100">
          </figure>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="d-flex flex-column justify-content-center align-items-start gap-2 gap-md-4 h-100"
          data-aos="fade-down">
          <div>
            <h6>Global Financial Technology Platform</h6>
          </div>
          <div>
            <h1>Bank like a global <span>business</span>, from anywhere</h1>
          </div>
          <div>
            <p>Issue verified USD accounts, get paid worldwide, and transact confidently with our comprehensive financial platform designed for modern businesses.</p>
          </div>
          <div class="d-flex justify-content-center align-items-center gap-2">
            <a href="{{ route('auth') }}" class="btn btn-primary px-4 py-2">Get Started</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.1. Hero Section ========  -->
<!-- ======== 1.2. Financial Section ========  -->
<section class="Financial PadTopBottom">
  <div class="container">
      <div class="d-flex flex-column justify-content-center align-items-center gap-4">
        <div class="d-flex flex-column gap-3 text-center">
          <h2>Features</h2>
          <p>Empowering your business with global financial capabilities</p>
        </div>
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>✅ Verified USD Accounts</h5>
                <p>Get dedicated US bank details for your business with full verification.</p>
                <h3>01</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>💱 Receive Payments Globally</h5>
                <p>Easily accept payments from international clients in USD.</p>
                <h3>02</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>🌍 Global Payouts</h5>
                <p>Send payments to partners and vendors worldwide in multiple currencies.</p>
                <h3>03</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>🛡️ Secure Transactions</h5>
                <p>Conduct your business with confidence using our compliant and secure platform.</p>
                <h3>04</h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.2. Financial Section ========  -->
<!-- ======== 1.3. Partners Section ========  -->
<section class="Partners PadBottom">
  <div class="container">
    <div class="BrandSlider">
      <div class="d-none">
        <h2>Partners</h2>
      </div>
      <figure class="brand-item mx-5">
        <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
      </figure>
      <figure class="brand-item mx-5">
        <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
      </figure>
      <figure class="brand-item mx-5">
        <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
      </figure>
      <figure class="brand-item mx-5">
        <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
      </figure>
      <figure class="brand-item mx-5">
        <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
      </figure>
      <figure class="brand-item mx-5">
        <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
      </figure>
    </div>
  </div>
</section>
<!-- ======== End of 1.3. Partners Section ========  -->
<!-- ======== 1.4. Track Section ========  -->
<section class="Track PadBottom">
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-5 col-12">
        <div data-aos="fade-up">
          <div class="d-flex flex-column gap-4">
            <div class="d-flex flex-column gap-3">
              <h2>USD Bank Accounts for <span>Companies</span></h2>
              <p>Pay overseas contractors easily using US business accounts with our comprehensive financial platform designed for global businesses.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/profile.webp') }}" alt="Graph" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2 align-items-start">
                <h4>Instant Account Setup</h4>
                <p>Get your USD business account verified and ready within minutes, not weeks</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/tasks-note.webp') }}" alt="Profile" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2">
                <h4>Global Payment Processing</h4>
                <p>Send and receive payments worldwide with competitive exchange rates</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/graph-scale-up.webp') }}" alt="Tasks_Note" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2">
                <h4>Compliance & Security</h4>
                <p>Bank-grade security with full regulatory compliance for peace of mind</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="d-flex justify-content-center align-items-center" data-aos="fade-down">
          <div class="d-flex align-items-center gap-4">
            <figure class="d-flex align-items-center justify-content-center MovingAnimation">
              <img src="{{ asset('assets/images/index/Track-software.webp') }}" alt="Track_software">
            </figure>
            <figure class="MovingAnimation">
              <img src="{{ asset('assets/images/index/Tracking-mobile.webp') }}" alt="Tracking_mobile">
            </figure>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.4. Track Section ========  -->
<!-- ======== 1.5. Accounting Section ========  -->
<section class="Accounting PadTopBottom">
  <div class="container">
    <div class="d-flex align-items-center justify-content-center gap-4 flex-lg-row flex-column">
      <div class="d-flex flex-sm-row flex-column justify-content-around align-items-center gap-sm-0 gap-4">
        <div class="d-flex flex-column gap-4 mt-0" data-aos="fade-down">
          <div class="d-flex flex-column gap-3">
            <h2>Fintech Service for <span>Global Businesses</span></h2>
            <p>Fintech service enabling companies to set up USD accounts for easy payments to overseas contractors with comprehensive financial solutions.</p>
          </div>
          <div>
            <a href="https://paynexapp.com" class="hover1">Read More</a>
          </div>
        </div>
        <figure class="d-flex align-items-center justify-content-center" data-aos="fade">
          <img src="{{ asset('assets/images/index/Accounting-mobile.webp') }}" alt="AccountMobile">
        </figure>
      </div>
      <div class="d-flex flex-lg-column flex-row align-items-center justify-content-center gap-4 py-0">
        <div class="d-flex gap-3 py-lg-3 px-lg-4 py-md-5 px-md-4 py-4 px-4" data-aos="fade-up">
          <figure class="d-flex align-items-center">
            <img src="{{ asset('assets/images/icons/balance.webp') }}" alt="Balance">
          </figure>
          <div class="d-flex flex-column gap-2">
            <h4>USD Business Accounts</h4>
            <p>Dedicated US bank accounts for seamless international transactions</p>
          </div>
        </div>
        <div class="d-flex gap-3 py-lg-3 px-lg-4 py-md-5 px-md-4 py-4 px-4" data-aos="fade-up">
          <figure class="d-flex align-items-center">
            <img src="{{ asset('assets/images/icons/lockup.webp') }}" alt="Lockup">
          </figure>
          <div class="d-flex flex-column gap-2">
            <h4>Cross-Border Payments</h4>
            <p>Send and receive payments globally with competitive rates</p>
          </div>
        </div>
        <div class="d-flex gap-3 py-lg-3 px-lg-4 py-md-5 px-md-4 py-4 px-4" data-aos="fade-up">
          <figure class="d-flex align-items-center">
            <img src="{{ asset('assets/images/icons/money.webp') }}" alt="Money">
          </figure>
          <div class="d-flex flex-column gap-2">
            <h4>Compliance & KYB</h4>
            <p>Full regulatory compliance with Know Your Business verification</p>
          </div>
        </div>
        <div class="d-flex gap-3 py-lg-3 px-lg-4 py-md-5 px-md-4 py-4 px-4" data-aos="fade-up">
          <figure class="d-flex align-items-center">
            <img src="{{ asset('assets/images/icons/graph-scale-down.webp') }}" alt="Graph_Scale_Down">
          </figure>
          <div class="d-flex flex-column gap-2">
            <h4>API for Platforms</h4>
            <p>Integrate our services seamlessly into your existing platform</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.5. Accounting Section ========  -->
<!-- ======== 1.6. Gallery Section ========  -->
<section class="Gallery PadTopBottom">
  <div class="container">
    <div class="d-flex flex-column justify-content-center gap-lg-5 gap-md-4 gap-3">
      <div class="d-flex flex-column justify-content-center align-items-center gap-lg-4 gap-3">
        <div class="d-flex flex-column gap-3 text-center">
          <h2>View App <span>Features</span> Gallery</h2>
          <p>Paynex gives you full control over your finances.Seamless transactions, fast currency conversions, and a trusted platform designed for real-world business.</p>
        </div>
      </div>
      <div>
        <div class="gallery-slider" data-aos="fade">
          <figure class="gallery-item">
            <img src="{{ asset('assets/images/index/Mobile-Gallery1.webp') }}" alt="gallery_1">
          </figure>
          <figure class="gallery-item">
            <img src="{{ asset('assets/images/index/Mobile-Gallery2.webp') }}" alt="gallery_2">
          </figure>
          <figure class="gallery-item">
            <img src="{{ asset('assets/images/index/Mobile-Gallery3.webp') }}" alt="gallery_3">
          </figure>
          <figure class="gallery-item">
            <img src="{{ asset('assets/images/index/Mobile-Gallery1.webp') }}" alt="gallery_4">
          </figure>
          <figure class="gallery-item">
            <img src="{{ asset('assets/images/index/Mobile-Gallery4.webp') }}" alt="gallery_5">
          </figure>
          <figure class="gallery-item">
            <img src="{{ asset('assets/images/index/Mobile-Gallery3.webp') }}" alt="gallery_6">
          </figure>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.6. Gallery Section ========  -->
<!-- ======== 1.7. Testimonials Section ======== -->

<!-- ======== End of 1.7. Testimonials Section ========  -->
<!-- ======== 1.8. Download App ========  -->
<section class="DownloadApp PadBottom">
  <div class="position-relative">
    <div class="position-absolute w-100"></div>
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-4">
        <div class="d-flex flex-column gap-3 z-1">
          <h2>Download Latest Version Of The <span>App From</span></h2>
          <p>We're working on exciting new features for our mobile app. Stay tuned for updates on enhanced banking capabilities, real-time transaction tracking, and seamless global payment management. </p>
          <div class="d-flex justify-content-start align-items-start gap-4 my-3">
            <a href="#">
              <figure>
                <img src="{{ asset('assets/images/icons/apple-store.webp') }}" alt="getonapple">
              </figure>
            </a>
            <a href="#">
              <figure>
                <img src="{{ asset('assets/images/icons/google-play.webp') }}" alt="getongoogle">
              </figure>
            </a>
          </div>
        </div>
        <div class="border-0 d-flex justify-content-md-end justify-content-center">
          <div class="d-flex justify-content-center align-items-center">
            <div class="d-flex justify-content-center align-items-center gap-4 position-relative px-4">
              <figure class="d-flex align-items-center justify-content-center z-1 MovingAnimation">
                <img src="{{ asset('assets/images/index/Download-App.webp') }}" alt="Download_App">
              </figure>
              <div class="position-absolute"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.8. Download App ========  -->
<!-- ======== 1.9. Pricing Section ========  -->
<section class="Pricing">
  <div class="container">
    <div>
      <div
        class="d-flex flex-md-row flex-column justify-content-center align-items-md-center align-items-start gap-md-4 gap-2 mb-md-5 mb-4">
        <div class="border-0">
          <h2>Choose The <span>Perfect Plan</span> For Your Business</h2>
        </div>
        <div class="border-0">
          <p>Flexible pricing options designed to scale with your business needs. Start with our basic plan and upgrade as you grow.</p>
        </div>
      </div>
      <div class="row g-md-4 g-3">
        <div class="col-lg-4 col-md-6 col-12">
          <div class="d-flex flex-column justify-content-between align-items-start gap-4 p-md-5 p-4">
            <div class="d-flex flex-column justify-content-start align-items-start gap-3">
              <h4>Starter Plan</h4>
              <p>Perfect for small businesses getting started</p>
            </div>
            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-check d-flex align-items-center justify-content-center  "></i>
                <h6>USD Business Account</h6>
              </div>
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-check d-flex align-items-center justify-content-center  "></i>
                <h6>Up to $10K monthly volume</h6>
              </div>
            </div>
            <div class="d-flex flex-row align-items-end gap-2">
              <h2>$29</h2>
              <p>Per Month</p>
            </div>
            <div class="w-100">
              <a href="pricing.html" class="hover1 w-100">Get Started</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
          <div class="d-flex flex-column justify-content-between align-items-start gap-4 p-md-5 p-4">
            <div class="d-flex flex-column justify-content-start align-items-start gap-3">
              <h4>Business Plan</h4>
              <p>Ideal for growing companies with higher volumes</p>
            </div>
            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-check d-flex align-items-center justify-content-center  "></i>
                <h6>Multiple USD Accounts</h6>
              </div>
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-check d-flex align-items-center justify-content-center  "></i>
                <h6>Up to $100K monthly volume</h6>
              </div>
            </div>
            <div class="d-flex flex-row align-items-end gap-2">
              <h2>$99</h2>
              <p>Per Month</p>
            </div>
            <div class="w-100">
              <a href="pricing.html" class="hover1 w-100">Get Started</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
          <div class="d-flex flex-column justify-content-between align-items-start gap-4 p-md-5 p-4">
            <div class="d-flex flex-column justify-content-start align-items-start gap-3">
              <h4>Enterprise Plan</h4>
              <p>Custom solutions for large-scale operations</p>
            </div>
            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-check d-flex align-items-center justify-content-center  "></i>
                <h6>Unlimited USD Accounts</h6>
              </div>
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-check d-flex align-items-center justify-content-center  "></i>
                <h6>Unlimited monthly volume</h6>
              </div>
            </div>
            <div class="d-flex flex-row align-items-end gap-2">
              <h2>Custom</h2>
              <p>Contact Sales</p>
            </div>
            <div class="w-100">
              <a href="pricing.html" class="hover1 w-100">Get Started</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of 1.9. Pricing Section ========  -->

<!-- ======== End of 1.10. Blogs Section ========  -->
@endsection