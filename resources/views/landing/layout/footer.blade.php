<!-- Footer Section Start -->
<footer class="footer bg-secondary text-white pt-5">
  <div class="container">
    <div class="footer-inner pb-5">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="footer-about">
            <img src="{{ asset('landing-assets/images/logo-w.png') }}" alt="Logo Footer" class="mb-3" style="max-height: 42px;">
            <p class="text-white-50">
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
            <h5 class="text-white mb-3">Navigasi</h5>
            <ul class="list-unstyled text-white-50">
              <li class="mb-2"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
              <li class="mb-2"><a href="{{ route('campaigns.index') }}" class="text-white-50 text-decoration-none">Program Donasi</a></li>
              <li class="mb-2"><a href="{{ route('donate') }}" class="text-white-50 text-decoration-none">Cara Donasi</a></li>
              <li class="mb-2"><a href="{{ route('donate.receipts') }}" class="text-white-50 text-decoration-none">Cek Kwitansi</a></li>
              <li class="mb-2"><a href="{{ route('admin.dashboard') }}" class="text-white-50 text-decoration-none">Admin Panel</a></li>
            </ul>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="footer-contact">
            <h5 class="text-white mb-3">Hubungi Kami</h5>
            <ul class="list-unstyled text-white-50">
              <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Jl. Pemuda Kemanusiaan No. 7, Jakarta</li>
              <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i> bantuan@donasi.id</li>
              <li><i class="fas fa-phone me-2 text-primary"></i> +62 812-3456-7890</li>
            </ul>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="footer-badge">
            <h5 class="text-white mb-3">Aman & Terpercaya</h5>
            <p class="small text-white-50">
              Setiap donasi yang masuk diawasi dan tercatat secara transparan dengan audit berkala.
            </p>
            <div class="p-3 bg-dark bg-opacity-25 rounded border border-secondary">
              <div class="d-flex align-items-center">
                <i class="fas fa-check-circle text-success fs-3 me-3"></i>
                <div>
                  <h6 class="text-white mb-0">100% Terverifikasi</h6>
                  <small class="text-white-50">Lembaga Amal Resmi</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom border-top border-secondary py-3 text-center text-white-50 small">
      <p class="mb-0">&copy; {{ date('Y') }} Project Akhir PBF - Platform Penggalangan Dana Online.</p>
    </div>
  </div>
</footer>
<!-- Footer Section End -->
