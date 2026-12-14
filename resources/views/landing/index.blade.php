@extends('landing.layout.app')

@section('title', 'Beranda - Platform Penggalangan Dana & Donasi Peduli Sesama')

@section('styles')
<style>
  .hero-showcase {
    position: relative;
    height: 360px;
    overflow: hidden;
    border-radius: 0.75rem;
  }

  .hero-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .hero-slide.is-active {
    opacity: 1;
    pointer-events: auto;
    z-index: 2;
  }

  .hero-slide-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1.06);
    transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .hero-slide.is-active .hero-slide-img {
    transform: scale(1);
  }

  .hero-slide-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.1) 0%, rgba(15, 23, 42, 0.55) 100%);
  }

  .hero-slide-card {
    position: absolute;
    bottom: 16px;
    left: 50%;
    width: 88%;
    transform: translate(-50%, 12px);
    opacity: 0;
    transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.12s,
                opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.12s;
  }

  .hero-slide.is-active .hero-slide-card {
    transform: translate(-50%, 0);
    opacity: 1;
  }

  .hero-showcase-dots {
    position: absolute;
    top: 14px;
    right: 14px;
    z-index: 5;
    display: flex;
    gap: 6px;
  }

  .hero-showcase-dot {
    width: 8px;
    height: 8px;
    padding: 0;
    border: none;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.45);
    cursor: pointer;
    transition: width 0.3s ease, background-color 0.3s ease;
  }

  .hero-showcase-dot.is-active {
    width: 24px;
    background: #FF6D12;
  }
</style>
@endsection

@section('content')
<!-- Hero / Banner Section Start -->
<section class="banner-section position-relative py-5" style="background: linear-gradient(135deg, #1f2937 0%, #111827 100%); min-height: 520px;">
  <div class="container py-5">
    <div class="row align-items-center">
      <div class="col-lg-7 text-white">
        <span class="badge bg-primary text-uppercase px-3 py-2 mb-3 fw-semibold">Platform Donasi Terpercaya</span>
        <h1 class="display-4 fw-bold text-white mb-4">
          Uluran Tangan Kita, <br><span class="text-warning">Harapan Hidup</span> Bagi Mereka
        </h1>
        <p class="lead text-white-50 mb-4" style="max-width: 600px;">
          Bantu saudara-saudara kita yang membutuhkan biaya pengobatan darurat, pendidikan pelosok, dan pemulihan bencana. Bersama kita wujudkan kebaikan yang transparan dan tepat sasaran.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="{{ route('donate') }}" class="btn btn-warning btn-lg px-4 py-3 fw-bold text-dark shadow">
            <i class="fas fa-heart me-2 text-danger"></i> Mulai Donasi Sekarang
          </a>
          <a href="{{ route('campaigns.index') }}" class="btn btn-outline-light btn-lg px-4 py-3">
            Lihat Program Bantuan <i class="fas fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-center">
        <div class="position-relative p-3 bg-white bg-opacity-10 rounded-4 border border-secondary shadow-lg">
          @if($featuredCampaigns->isNotEmpty())
            <div class="hero-showcase" id="heroCampaignShowcase">
              @if($featuredCampaigns->count() > 1)
                <div class="hero-showcase-dots" role="tablist" aria-label="Program unggulan">
                  @foreach($featuredCampaigns as $index => $campaign)
                    <button type="button"
                            class="hero-showcase-dot {{ $index === 0 ? 'is-active' : '' }}"
                            data-slide-index="{{ $index }}"
                            aria-label="Tampilkan {{ $campaign->title }}"></button>
                  @endforeach
                </div>
              @endif

              @foreach($featuredCampaigns as $index => $campaign)
                <a href="{{ route('campaigns.show', $campaign) }}"
                   class="hero-slide text-decoration-none {{ $index === 0 ? 'is-active' : '' }}">
                  <img src="{{ $campaign->image_url }}" alt="{{ $campaign->title }}" class="hero-slide-img">
                  <div class="hero-slide-overlay"></div>
                  <div class="hero-slide-card bg-white p-3 rounded-3 shadow text-dark text-start">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                      <span class="fw-bold small text-truncate me-2" style="color: #FF6D12;">{{ $campaign->title }}</span>
                      <span class="badge bg-danger flex-shrink-0">{{ $campaign->days_left }} Hari Lagi</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                      <div class="progress-bar {{ $campaign->progress_percentage >= 80 ? 'bg-success' : 'bg-primary' }}"
                           role="progressbar"
                           style="width: {{ $campaign->progress_percentage }}%;"
                           aria-valuenow="{{ $campaign->progress_percentage }}"
                           aria-valuemin="0"
                           aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2 small">
                      <span class="text-muted">Terkumpul: <strong class="text-dark">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</strong></span>
                      <span class="text-muted">Target: <strong class="text-dark">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</strong></span>
                    </div>
                  </div>
                </a>
              @endforeach
            </div>
          @else
            <img src="{{ asset('landing-assets/images/volunteers-working-for-charity-foundation-2021-09-01-15-27-14-utc.jpg') }}" alt="Charity Banner" class="img-fluid rounded-3 shadow" style="max-height: 360px; width: 100%; object-fit: cover;">
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Hero / Banner Section End -->

<!-- Transparency Stat Section Start -->
<section class="py-4 bg-light border-bottom" id="stat-section">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-3 col-6">
        <div class="p-3">
          <h3 class="fw-bold text-primary mb-1">Rp {{ number_format($totalCollected, 0, ',', '.') }}</h3>
          <p class="text-muted mb-0 small">Total Donasi Terkumpul</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="p-3">
          <h3 class="fw-bold text-primary mb-1">{{ $totalCampaigns }} Program</h3>
          <p class="text-muted mb-0 small">Kampanye Aktif Terverifikasi</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="p-3">
          <h3 class="fw-bold text-primary mb-1">{{ number_format($totalDonors, 0, ',', '.') }}+</h3>
          <p class="text-muted mb-0 small">Orang Baik / Donatur</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="p-3">
          <h3 class="fw-bold text-primary mb-1">100%</h3>
          <p class="text-muted mb-0 small">Laporan Penyaluran Terbuka</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Transparency Stat Section End -->

<!-- Featured Campaigns Section Start -->
<section class="py-5" id="campaigns-section">
  <div class="container py-4">
    <div class="text-center mb-5">
      <span class="text-primary text-uppercase fw-bold small">Program Mendesak</span>
      <h2 class="fw-bold mt-2">Bantu Mereka yang Membutuhkan Segera</h2>
      <p class="text-muted mx-auto" style="max-width: 650px;">
        Pilih program penggalangan dana yang sedang berjalan. Setiap rupiah yang kamu berikan sangat berarti bagi kehidupan mereka.
      </p>
    </div>

    <div class="row g-4">
      @foreach($featuredCampaigns as $campaign)
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="position-relative">
              <img src="{{ $campaign->image_url }}" class="card-img-top" alt="{{ $campaign->title }}" style="height: 220px; object-fit: cover;">
              <span class="badge {{ ($campaign->category->slug ?? '') === 'kemanusiaan' ? 'badge-kemanusiaan' : ($campaign->category->badge_class ?? 'bg-primary') }} badge-campaign position-absolute top-0 start-0 m-3 px-3 py-2">
                {{ $campaign->category->name ?? 'Umum' }}
              </span>
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <h5 class="card-title fw-bold">
                <a href="{{ route('campaigns.show', $campaign) }}" class="text-dark text-decoration-none hover-primary">
                  {{ $campaign->title }}
                </a>
              </h5>
              <p class="card-text text-muted small mb-4 flex-grow-1">
                {{ $campaign->summary }}
              </p>
              <div class="mb-3">
                <div class="d-flex justify-content-between small text-muted mb-1">
                  <span>Terkumpul</span>
                  <span class="fw-bold text-dark">{{ $campaign->progress_percentage }}%</span>
                </div>
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar {{ $campaign->progress_percentage >= 80 ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $campaign->progress_percentage }}%"></div>
                </div>
                <div class="d-flex justify-content-between small mt-2">
                  <span class="{{ $campaign->progress_percentage >= 80 ? 'text-success' : 'text-primary' }} fw-bold">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</span>
                  <span class="text-muted">Target: Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <span class="small text-muted"><i class="far fa-clock me-1"></i> Sisa {{ $campaign->days_left }} hari</span>
                <a href="{{ route('donate', ['campaign_id' => $campaign->id]) }}" class="btn btn-sm btn-primary px-3 rounded-pill">
                  Donasi Sekarang
                </a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="text-center mt-5">
      <a href="{{ route('campaigns.index') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill">
        Jelajahi Semua Program Donasi <i class="fas fa-chevron-right ms-1"></i>
      </a>
    </div>
  </div>
</section>
<!-- Featured Campaigns Section End -->

<!-- How It Works Section Start -->
<section class="py-5 bg-light" id="transparansi-section">
  <div class="container py-4">
    <div class="text-center mb-5">
      <span class="text-primary text-uppercase fw-bold small">Alur Donasi</span>
      <h2 class="fw-bold mt-2">Mudah, Cepat, dan Transparan</h2>
      <p class="text-muted">Hanya butuh 3 langkah sederhana untuk menebarkan kebaikan.</p>
    </div>

    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100">
          <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle" style="width: 70px; height: 70px;">
              <span class="material-symbols-outlined" style="font-size: 32px;">search</span>
            </span>
          </div>
          <h5 class="fw-bold mb-2">1. Pilih Program</h5>
          <p class="text-muted small mb-0">Temukan kampanye penggalangan dana yang sesuai dengan niat kebaikan dan kepedulianmu.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100">
          <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle" style="width: 70px; height: 70px;">
              <span class="material-symbols-outlined" style="font-size: 32px;">account_balance_wallet</span>
            </span>
          </div>
          <h5 class="fw-bold mb-2">2. Salurkan Dana</h5>
          <p class="text-muted small mb-0">Tentukan nominal donasi dan pilih metode pembayaran favoritmu (Transfer Bank, QRIS, E-Wallet).</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100">
          <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 70px; height: 70px;">
              <span class="material-symbols-outlined" style="font-size: 32px;">receipt_long</span>
            </span>
          </div>
          <h5 class="fw-bold mb-2">3. Pantau Laporan</h5>
          <p class="text-muted small mb-0">Dapatkan update kabar penyaluran dana secara berkala langsung di halaman kampanye.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- How It Works Section End -->

<!-- Call to Action Banner Start -->
<section class="py-5 bg-primary text-white text-center">
  <div class="container py-3">
    <h2 class="display-6 fw-bold mb-3 text-white">Siap Menjadi Jembatan Kebaikan Hari Ini?</h2>
    <p class="lead mb-4 text-white mx-auto" style="max-width: 650px; opacity: 0.9;">
      Berapapun donasi yang kamu sisihkan, itu adalah secercah harapan besar bagi saudara kita.
    </p>
    <a href="{{ route('donate') }}" class="btn btn-cta-cream btn-lg px-5 py-3 fw-bold rounded-pill">
      Salurkan Bantuan Sekarang <i class="fas fa-arrow-right ms-2"></i>
    </a>
  </div>
</section>
<!-- Call to Action Banner End -->
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const showcase = document.getElementById('heroCampaignShowcase');
  if (!showcase) return;

  const slides = showcase.querySelectorAll('.hero-slide');
  const dots = showcase.querySelectorAll('.hero-showcase-dot');
  if (slides.length <= 1) return;

  let current = 0;
  let timer = null;

  function showSlide(index) {
    slides[current].classList.remove('is-active');
    if (dots[current]) dots[current].classList.remove('is-active');

    current = (index + slides.length) % slides.length;

    slides[current].classList.add('is-active');
    if (dots[current]) dots[current].classList.add('is-active');
  }

  function startAutoplay() {
    stopAutoplay();
    timer = setInterval(function () {
      showSlide(current + 1);
    }, 5000);
  }

  function stopAutoplay() {
    if (timer) {
      clearInterval(timer);
      timer = null;
    }
  }

  dots.forEach(function (dot) {
    dot.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const idx = parseInt(dot.getAttribute('data-slide-index'), 10);
      showSlide(idx);
      startAutoplay();
    });
  });

  showcase.addEventListener('mouseenter', stopAutoplay);
  showcase.addEventListener('mouseleave', startAutoplay);

  startAutoplay();
});
</script>
@endsection
