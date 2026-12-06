<!-- Footer Section Start -->
<footer class="footer text-light pt-5" style="background-color: #1e293b !important; background-image: none !important;">
  <div class="container">
    <div class="footer-inner pb-5">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="footer-about">
            <img src="{{ asset('landing-assets/images/logo-w.png') }}" alt="Logo Footer" class="mb-3" style="max-height: 42px;">
            <p class="text-white" style="color: #ffffff !important;">
              Wadah gotong royong dan penggalangan dana online transparan untuk membantu sesama yang membutuhkan bantuan medis, pendidikan, bencana alam, dan kemanusiaan.
            </p>
            <div class="social-links d-flex gap-3 mt-3">
              <a href="#" class="text-white"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
              <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
              <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-2 col-md-6">
          <div class="footer-links">
            <h5 class="text-white mb-3" style="color: #ffffff !important;">Navigasi</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><a href="{{ route('home') }}" class="text-white text-decoration-none" style="color: #ffffff !important;">Beranda</a></li>
              <li class="mb-2"><a href="{{ route('campaigns.index') }}" class="text-white text-decoration-none" style="color: #ffffff !important;">Program Donasi</a></li>
              <li class="mb-2"><a href="{{ route('donate') }}" class="text-white text-decoration-none" style="color: #ffffff !important;">Cara Donasi</a></li>
              <li class="mb-2"><a href="{{ route('donate.receipts') }}" class="text-white text-decoration-none" style="color: #ffffff !important;">Cek Kwitansi</a></li>
              <li class="mb-2"><a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none" style="color: #ffffff !important;">Admin Panel</a></li>
            </ul>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="footer-contact">
            <h5 class="text-white mb-3" style="color: #ffffff !important;">Hubungi Kami</h5>
            <ul class="list-unstyled text-white">
              <li class="mb-2" style="color: #ffffff !important;"><i class="fas fa-map-marker-alt me-2 text-warning"></i> Jl. Pemuda Kemanusiaan No. 7, Jakarta</li>
              <li class="mb-2" style="color: #ffffff !important;"><i class="fas fa-envelope me-2 text-warning"></i> bantuan@donasi.id</li>
              <li style="color: #ffffff !important;"><i class="fas fa-phone me-2 text-warning"></i> +62 812-3456-7890</li>
            </ul>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="footer-badge">
            <h5 class="text-white mb-3" style="color: #ffffff !important;">Aman & Terpercaya</h5>
            <p class="small text-white" style="color: #ffffff !important;">
              Setiap donasi yang masuk diawasi dan tercatat secara transparan dengan audit berkala.
            </p>
            <div class="p-3 rounded border border-secondary" style="background-color: #0f172a !important;">
              <div class="d-flex align-items-center">
                <i class="fas fa-check-circle text-success fs-3 me-3"></i>
                <div>
                  <h6 class="text-white mb-0" style="color: #ffffff !important;">100% Terverifikasi</h6>
                  <small class="text-white" style="color: #ffffff !important;">Lembaga Amal Resmi</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom border-top border-secondary py-3 text-center text-white small" style="background-color: #1e293b !important; color: #ffffff !important;">
      <p class="mb-0" style="color: #ffffff !important;">&copy; {{ date('Y') }} Project Akhir PBF - Platform Penggalangan Dana Online.</p>
    </div>
  </div>
</footer>
<!-- Footer Section End -->
