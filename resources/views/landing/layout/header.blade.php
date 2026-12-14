<!-- Header Section Start -->
<header class="position-relative" style="z-index: 1030;">
  <!-- Top Bar -->
  <div class="header-top py-2 bg-secondary text-white">
    <div class="container">
      <div class="header-top-inner">
        <div class="row align-items-center">
          <div class="col-lg-6 col-md-7">
            <div class="header-top-left">
              <ul class="list-unstyled d-flex gap-3 small mb-0">
                <li><i class="fas fa-phone me-2 text-primary"></i>+62 (021) 555-0199</li>
                <li><i class="far fa-envelope me-2 text-primary"></i>peduli@donasi.id</li>
                <li class="d-none d-sm-inline"><i class="fas fa-shield-alt me-2 text-primary"></i>Aman & Terpercaya</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-6 col-md-5">
            <div class="header-top-right d-flex align-items-center justify-content-end gap-3">
              <a href="{{ route('donate.receipts') }}" class="small text-white-50 text-decoration-none hover-white">
                <i class="fas fa-receipt me-1"></i> Cek Kwitansi
              </a>
              <a href="{{ route('admin.dashboard') }}" class="small text-white-50 text-decoration-none hover-white">
                <i class="fas fa-user-shield me-1"></i> Panel Admin
              </a>
              <a href="{{ route('donate') }}" class="btn-primary text-decoration-none py-1 px-3 small rounded">
                Donasi Sekarang <i class="fas fa-heart ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Navigation Bar -->
  <div class="header-nav header-nav-menu py-3" id="header-nav-menu">
    <div class="container">
      <div class="header-nav-inner d-flex justify-content-between align-items-center">
        <div class="header-logo">
          <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('landing-assets/images/logo.svg') }}" alt="Logo" style="max-height: 46px;">
          </a>
        </div>

        <div class="header-nav-right d-flex align-items-center">
          <div class="navbar-collapse justify-content-center" id="bs-example-navbar-collapse-1">
            <ul class="navbar-nav flex-row align-items-center gap-4" id="responsive-menu">
              <li class="nav-item">
                <a class="nav-link text fw-bold {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                  Beranda
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text fw-bold {{ request()->routeIs('campaigns*') ? 'active' : '' }}" href="{{ route('campaigns.index') }}">
                  Program Donasi
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text fw-bold" href="{{ route('home') }}#about-section">Tentang Kami</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text fw-bold" href="{{ route('home') }}#transparansi-section">Transparansi</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text fw-bold {{ request()->routeIs('donate') ? 'active' : '' }}" href="{{ route('donate') }}">
                  Salurkan Donasi
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div id="slicknav-mobile"></div>
      </div>
    </div>
  </div>
</header>
<!-- Header Section End -->
