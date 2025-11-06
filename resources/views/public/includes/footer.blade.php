<footer>
    <hr>
    <div class="container">
      <div class="row gy-lg-0 gy-md-5 gy-4">
        <!-- PAYNEX Brand Section -->
        <div class="col-lg-3 col-sm-6 col-12">
          <div class="d-flex flex-column align-items-start gap-3">
            <div>
              <figure class="mb-3">
                <img src="{{ asset('assets/myimages/logo.png') }}" alt="Paynex Logo" style="background: #fff; height: 35px; border-radius: 5px; padding: 6px;">
              </figure>
            </div>
            <div class="d-flex flex-column gap-2">
              <a href="{{ url('/about') }}" class="text-decoration-none">About</a>
              <a href="{{ url('/contact') }}" class="text-decoration-none">Contact</a>
            </div>
          </div>
        </div>
        
        <!-- Product Section -->
        <div class="col-lg-3 col-sm-6 col-12">
          <div class="d-flex flex-column align-items-start gap-3">
            <div>
              <h4 class="mb-3">Product</h4>
            </div>
            <div class="d-flex flex-column gap-2">
              <a href="{{ url('/usd-business-accounts') }}" class="text-decoration-none">USD Business Accounts</a>
              <a href="{{ url('/cross-border-payments') }}" class="text-decoration-none">Cross-Border Payments</a>
              <a href="{{ url('/approval-kyb') }}" class="text-decoration-none">Approval & KYB</a>
              <a href="{{ url('/api-platforms') }}" class="text-decoration-none">API for Platforms</a>
            </div>
          </div>
        </div>
        
        <!-- Legal Section -->
        <div class="col-lg-3 col-sm-6 col-12">
          <div class="d-flex flex-column align-items-start gap-3">
            <div>
              <h4 class="mb-3">Legal</h4>
            </div>
            <div class="d-flex flex-column gap-2">
              <a href="{{ url('/terms-of-use') }}" class="text-decoration-none">Terms of Use</a>
              <a href="{{ url('/privacy-policy') }}" class="text-decoration-none">Privacy Policy</a>
              <a href="{{ url('/cookie-policy') }}" class="text-decoration-none">Cookie Policy</a>
            </div>
          </div>
        </div>
        
        <!-- Newsletter Section -->
        <div class="col-lg-3 col-sm-6 col-12">
          <div class="d-flex flex-column align-items-start gap-3">
            <div>
              <h4 class="mb-3">Stay Ahead in Global Banking</h4>
              <p class="mb-3">Get updates on features and industry insights.</p>
            </div>
            <form id="newsletterForm" class="d-flex flex-column gap-3 w-100">
              <div class="d-flex gap-2">
                <input type="email" id="emailInput" name="email" placeholder="Enter your email" required
                  class="form-control" autocomplete="email">
                <button type="submit" class="btn btn-primary px-3">Subscribe</button>
              </div>
              <div id="footersuccessMessage" class="text-success" style="display: none;">
                <h6>Thank you for subscribing!</h6>
              </div>
            </form>
            <!-- Social Media Icons -->
            <div class="d-flex gap-3 mt-2">
<a href="https://x.com/paynexapp?s=21" target="_blank"
class="text-decoration-none" style="font-size: 1.2rem;"
title="Twitter/X">
<span style="color: #1DA1F2;">𝕏</span>
</a>

<a href="https://www.linkedin.com/in/olalekan-keefa-b33759390"
target="_blank" class="text-decoration-none" style="font-size: 1.2rem;"
title="LinkedIn">
<span style="color: #0077B5;">in</span>
</a>

<a href="https://www.instagram.com/paynexapp?igsh=MTR3Z2pxZ3U0NzM1bA%3D%3D&utm_source=qr"
target="_blank" class="text-decoration-none" style="font-size: 1.2rem;"
title="Instagram">
<span style="color: #E4405F;">📷</span>
            </a>
           </div>
          </div>
        </div>
      </div>
    </div>
    <hr>
    <div class="container text-center mt-lg-5 mt-md-4 mt-3 px-3">
      <p class="mb-2">© 2025 Paynex App. All Rights Reserved.</p>
      <p class="mb-2">Paynex App provides financial technology services. Banking services are offered by licensed partners.</p>
      <p>Paynex App is not a bank.</p>
    </div>
  </footer>