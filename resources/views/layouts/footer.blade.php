  <!-- footer -->
  <!-- ================= FOOTER ================= -->
  <footer class="site-footer">
      <div class="footer-main">
          <div class="container">

              <!-- Logo -->
              <a href="index.html" class="footer-logo">
                  <img src="{{ Storage::url($setting->footer_logo) }}" alt="{{ $setting->company_name }}">
              </a>

              <!-- Follow us -->
              <p class="footer-follow-label">FOLLOW US</p>
              <div class="footer-social">
                  @if ($setting->facebook)
                      <a href="{{ $setting->facebook }}" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                  @endif
                  @if ($setting->youtube)
                      <a href="{{ $setting->youtube }}" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                  @endif
                  @if ($setting->instagram)
                      <a href="{{ $setting->instagram }}" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                  @endif
                  @if ($setting->phone_two)
                      <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->phone_two) }}" target="_blank"
                          aria-label="WhatsApp">
                          <i class="bi bi-whatsapp"></i>
                      </a>
                  @endif
              </div>

              <!-- Contact info boxes -->
              <div class="footer-info-grid">
                  <div class="footer-info-box">
                      <span class="footer-info-icon"><i class="bi bi-geo-alt-fill"></i></span>
                      <span class="footer-info-text">
                          {{ $setting->address }}
                      </span>
                  </div>
                  <div class="footer-info-box">
                      <span class="footer-info-icon"><i class="bi bi-telephone-fill"></i></span>
                      <span class="footer-info-text">
                          <a href="tel:{{ $setting->phone_one }}">{{ $setting->phone_one }}</a>
                      </span>
                  </div>
                  <div class="footer-info-box">
                      <span class="footer-info-icon"><i class="bi bi-envelope-fill"></i></span>
                      <span class="footer-info-text">
                          <a href="mailto:{{ $setting->email_one }}">{{ $setting->email_one }}</a>
                      </span>
                  </div>
                  <div class="footer-info-box">
                      <span class="footer-info-icon"><i class="bi bi-clock-fill"></i></span>
                      <span class="footer-info-text">
                          {{ $setting->working }}
                      </span>
                  </div>
              </div>

             <!-- Important line -->
                <div class="footer-important">
                    <p class="footer-important-title">IMPORTANT LINE</p>
                    <ul class="footer-important-links">
                        <li><a href="{{ route('privacy-policy') }}">গোপনীয়তা নীতি</a></li>
                        <li><a href="{{ route('warranty-policy') }}">শর্তাবলী</a></li>
                        <li><a href="{{ route('refund-policy') }}">রিফান্ড নীতি</a></li>
                        <li><a href="{{ route('delivery-policy') }}">ডেলিভারি নীতি</a></li>
                        <li><a href="javascript:void(0)">ট্রেড লাইসেন্স : {{ $setting->trade_license }}</a></li>
                    </ul>
                </div>

          </div>
      </div>

      <!-- Bottom bar with payment methods -->
      <!-- Bottom bar with payment methods -->
      <div class="footer-bottom">
          <div class="container">
              <div class="footer-bottom-row">
                  <div class="footer-payments">
                      <img src="{{Storage::url($setting->payment_image)}}" alt="Payment Methods">
                  </div>
                  <p class="footer-copy">Copyright &copy; <span id="footerYear"></span> <span
                          style="color: #0b5fd8;">{{ $setting->copyright }}</span>, All Rights
                      Reserved.</p>
              </div>
          </div>
      </div>
  </footer>



  <!-- ===== WhatsApp Floating Button ===== -->
  <div class="wa-float">
      <a class="wa-float__link" href="https://wa.me/{{$setting->phone_one}}" target="_blank" rel="noopener"
          aria-label="WhatsApp e message koro">
          <span class="wa-float__ring" aria-hidden="true"></span>
          <svg viewBox="0 0 32 32" aria-hidden="true">
              <path
                  d="M16.004 3C9.377 3 4 8.373 4 15c0 2.13.56 4.13 1.54 5.86L4 29l8.34-1.5A11.94 11.94 0 0016.004 27C22.63 27 28 21.627 28 15S22.63 3 16.004 3z"
                  fill="none" />
              <path
                  d="M22.5 18.9c-.35-.18-2.07-1.02-2.39-1.14-.32-.12-.55-.18-.79.18-.23.35-.9 1.14-1.1 1.37-.2.23-.4.26-.75.09-.35-.18-1.47-.54-2.8-1.73-1.04-.92-1.74-2.06-1.94-2.41-.2-.35-.02-.54.15-.71.16-.16.35-.4.53-.6.18-.2.23-.35.35-.58.12-.23.06-.44-.03-.62-.09-.18-.79-1.9-1.08-2.6-.28-.68-.57-.59-.79-.6h-.67c-.23 0-.6.09-.92.44s-1.21 1.18-1.21 2.88 1.24 3.34 1.41 3.57c.18.23 2.44 3.73 5.92 5.23.83.36 1.47.57 1.98.73.83.26 1.58.23 2.18.14.66-.1 2.07-.85 2.36-1.66.29-.82.29-1.52.2-1.66-.08-.15-.31-.24-.66-.42z" />
              <path
                  d="M27.44 4.55C24.5 1.6 20.5 0 16.28 0 7.6 0 .55 7.05.55 15.73c0 2.78.72 5.5 2.1 7.9L.42 32l8.55-2.24c2.31 1.26 4.9 1.92 7.55 1.92h.01c8.68 0 15.73-7.05 15.73-15.73 0-4.2-1.64-8.15-4.63-11.4zM16.53 28.8h-.01c-2.36 0-4.68-.63-6.7-1.83l-.48-.29-4.97 1.3 1.33-4.85-.31-.5a13.03 13.03 0 01-2-6.9C3.4 8.15 9.14 2.4 16.53 2.4c3.53 0 6.85 1.37 9.34 3.87 2.5 2.5 3.87 5.82 3.86 9.35 0 7.39-6.01 13.18-13.2 13.18z"
                  fill-rule="evenodd" />
          </svg>
      </a>
      <span class="wa-float__tooltip">Message us on WhatsApp</span>
  </div>
