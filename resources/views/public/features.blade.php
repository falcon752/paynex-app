@extends('public.layout')
@section('title', 'Features | PAYNEX')
@section('content')
<!-- ======== Features Hero Section ======== -->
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
        <div class="d-flex flex-column justify-content-center align-items-start gap-2 gap-md-4 h-100" data-aos="fade-down">
          <div>
            <h6>Comprehensive Financial Platform</h6>
          </div>
          <div>
            <h1>Powerful Features for <span>Global Business</span></h1>
          </div>
          <div>
            <p>Discover the comprehensive suite of financial tools and services designed to empower your business with global banking capabilities, secure transactions, and seamless international operations.</p>
          </div>
          <div class="d-flex justify-content-center align-items-center gap-2">
            <a href="{{ route('auth') }}" class="btn btn-primary px-4 py-2">Get Started</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of Features Hero Section ======== -->

<!-- ======== Core Features Section ======== -->
<section class="Financial PadTopBottom">
  <div class="container">
    <div class="d-flex flex-column justify-content-center align-items-center gap-4">
      <div class="d-flex flex-column gap-3 text-center">
        <h2>Core Features</h2>
        <p>Everything you need to manage your global financial operations</p>
      </div>
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>✅ Verified USD Accounts</h5>
                <p>Get dedicated US bank details for your business with full verification and compliance.</p>
                <h3>01</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>💱 Global Payment Processing</h5>
                <p>Easily accept payments from international clients in USD and multiple currencies.</p>
                <h3>02</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>🌍 Cross-Border Transfers</h5>
                <p>Send payments to partners and vendors worldwide with competitive exchange rates.</p>
                <h3>03</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>🛡️ Bank-Grade Security</h5>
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
<!-- ======== End of Core Features Section ======== -->

<!-- ======== Advanced Features Section ======== -->
<section class="Track PadBottom">
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-5 col-12">
        <div data-aos="fade-up">
          <div class="d-flex flex-column gap-4">
            <div class="d-flex flex-column gap-3">
              <h2>Advanced Business <span>Features</span></h2>
              <p>Comprehensive financial tools designed for modern businesses operating in the global marketplace.</p>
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
                <h4>Multi-Currency Support</h4>
                <p>Handle transactions in USD, EUR, GBP, and other major currencies</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/graph-scale-up.webp') }}" alt="Tasks_Note" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2">
                <h4>Real-Time Analytics</h4>
                <p>Track your transactions and financial performance with detailed reporting</p>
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
<!-- ======== End of Advanced Features Section ======== -->

<!-- ======== Service Features Section ======== -->
<section class="Accounting PadTopBottom">
  <div class="container">
    <div class="d-flex align-items-center justify-content-center gap-4 flex-lg-row flex-column">
      <div class="d-flex flex-sm-row flex-column justify-content-around align-items-center gap-sm-0 gap-4">
        <div class="d-flex flex-column gap-4 mt-0" data-aos="fade-down">
          <div class="d-flex flex-column gap-3">
            <h2>Complete Financial <span>Solutions</span></h2>
            <p>From account setup to international payments, we provide everything your business needs for global financial operations.</p>
          </div>
          <div>
            <a href="{{ route('auth') }}" class="hover1">Start Your Journey</a>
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
            <h4>API Integration</h4>
            <p>Integrate our services seamlessly into your existing platform</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of Service Features Section ======== -->

<!-- ======== Security & Compliance Section ======== -->
<section class="Financial PadTopBottom">
  <div class="container">
    <div class="d-flex flex-column justify-content-center align-items-center gap-4">
      <div class="d-flex flex-column gap-3 text-center">
        <h2>Security & Compliance</h2>
        <p>Your business security is our top priority</p>
      </div>
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-4 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>🔒 Bank-Grade Encryption</h5>
                <p>All transactions and data are protected with military-grade encryption standards.</p>
                <h3>01</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>📋 Regulatory Compliance</h5>
                <p>Full compliance with international banking regulations and anti-money laundering laws.</p>
                <h3>02</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12" data-aos="fade">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-between gap-3">
                <h5>🛡️ Fraud Protection</h5>
                <p>Advanced fraud detection and prevention systems to keep your business safe.</p>
                <h3>03</h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of Security & Compliance Section ======== -->

<!-- ======== Integration Features Section ======== -->
<section class="Track PadBottom">
  <div class="container">
    <div class="row gy-5">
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
      <div class="col-lg-5 col-12">
        <div data-aos="fade-up">
          <div class="d-flex flex-column gap-4">
            <div class="d-flex flex-column gap-3">
              <h2>Easy <span>Integration</span></h2>
              <p>Seamlessly integrate PAYNEX into your existing business workflows and systems.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/profile.webp') }}" alt="Graph" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2 align-items-start">
                <h4>RESTful API</h4>
                <p>Comprehensive API for easy integration with your existing systems</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/tasks-note.webp') }}" alt="Profile" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2">
                <h4>Webhook Support</h4>
                <p>Real-time notifications for all transaction events and status updates</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <figure>
                <img src="{{ asset('assets/images/icons/graph-scale-up.webp') }}" alt="Tasks_Note" class="w-100">
              </figure>
              <div class="d-flex flex-column gap-2">
                <h4>SDK Libraries</h4>
                <p>Ready-to-use SDKs for popular programming languages and frameworks</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== End of Integration Features Section ======== -->

<!-- ======== CTA Section ======== -->
<section class="DownloadApp PadBottom">
  <div class="position-relative">
    <div class="position-absolute w-100"></div>
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-4">
        <div class="d-flex flex-column gap-3 z-1">
          <h2>Ready to Transform Your <span>Global Banking?</span></h2>
          <p>Join thousands of businesses already using PAYNEX to streamline their international financial operations and grow their global presence.</p>
          <div class="d-flex justify-content-start align-items-start gap-4 my-3">
            <a href="{{ route('auth') }}" class="btn btn-primary px-4 py-2">Get Started Now</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-primary px-4 py-2">Contact Sales</a>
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
<!-- ======== End of CTA Section ======== -->
@endsection

