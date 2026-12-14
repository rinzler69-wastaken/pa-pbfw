@extends('landing.layout.app')

@section('title', 'Detail Program Donasi - ' . $campaign->title)

@section('styles')
<style>
  .page-banner {
    min-height: 220px;
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
  }

  .page-banner .breadcrumb {
    min-height: auto;
    background-image: none;
    background-attachment: scroll;
  }
</style>
@endsection

@section('content')
<section class="page-banner d-flex align-items-center py-5 text-white" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.82) 0%, rgba(15, 23, 42, 0.68) 100%), url('{{ $campaign->image_url }}');">
  <div class="container">
    <nav aria-label="breadcrumb" style="--bs-breadcrumb-divider-color: rgba(255, 255, 255, 0.55);">
      <ol class="breadcrumb mb-2 small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}" class="text-white-50 text-decoration-none">Program Donasi</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{ \Illuminate\Support\Str::limit($campaign->title, 45) }}</li>
      </ol>
    </nav>
    <span class="badge {{ ($campaign->category->slug ?? '') === 'kemanusiaan' ? 'badge-kemanusiaan' : ($campaign->category->badge_class ?? 'bg-primary') }} badge-campaign px-3 py-2 mb-2">
      {{ $campaign->category->name ?? 'Umum' }}
    </span>
    <h1 class="h3 fw-bold text-white mb-0">{{ $campaign->title }}</h1>
  </div>
</section>

<div class="container py-5">
  <div class="row g-4">
    <!-- Main Detail Column -->
    <div class="col-lg-8">
      <h2 class="fw-bold mb-3">{{ $campaign->title }}</h2>
      <div class="d-flex flex-wrap align-items-center gap-3 mb-4 text-muted small">
        <span><i class="fas fa-tag text-primary me-1"></i> {{ $campaign->category->name ?? 'Umum' }}</span>
        <span><i class="far fa-calendar-alt text-primary me-1"></i> Dibuat: {{ $campaign->created_at->translatedFormat('d F Y') }}</span>
        <span><i class="fas fa-shield-alt text-success me-1"></i> Terverifikasi</span>
      </div>

      <div class="rounded-4 overflow-hidden mb-4 shadow-sm">
        <img src="{{ $campaign->image_url }}" alt="{{ $campaign->title }}" class="img-fluid w-100" style="max-height: 440px; object-fit: cover;">
      </div>

      <!-- Story -->
      <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
        <h4 class="fw-bold mb-3 border-bottom pb-2">Cerita Penggalangan Dana</h4>
        <div class="text-muted leading-relaxed">
          {!! nl2br(e($campaign->description)) !!}
        </div>
      </div>

      <!-- Recent Donors Section -->
      <div class="card border-0 shadow-sm rounded-3 p-4">
        <h5 class="fw-bold mb-3">Doa & Donasi Terbaru ({{ $donorCount }} Donatur)</h5>

        @forelse($campaign->donations as $donation)
          <div class="d-flex align-items-start gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; min-width: 44px;">
              {{ $donation->initials }}
            </div>
            <div>
              <div class="d-flex align-items-center gap-2">
                <strong class="text-dark">{{ $donation->display_name }}</strong>
                <span class="badge bg-light text-primary border">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
              </div>
              @if($donation->notes)
                <p class="small text-muted mb-1 mt-1">"{{ $donation->notes }}"</p>
              @endif
              <small class="text-muted" style="font-size: 11px;">{{ $donation->created_at->diffForHumans() }}</small>
            </div>
          </div>
        @empty
          <p class="text-muted small mb-0">Belum ada donasi terverifikasi untuk program ini. Jadilah donatur pertama!</p>
        @endforelse
      </div>
    </div>

    <!-- Sidebar Donation Box -->
    <div class="col-lg-4">
      <div class="card border-0 shadow rounded-4 p-4 sticky-top" style="top: 100px; z-index: 10;">
        <span class="text-muted small">Dana Terkumpul</span>
        <h3 class="fw-bold text-primary mb-1">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</h3>
        <p class="small text-muted mb-3">dari target <strong>Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</strong></p>

        <div class="progress mb-2" style="height: 10px;">
          <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $campaign->progress_percentage }}%"></div>
        </div>
        <div class="d-flex justify-content-between small text-muted mb-4">
          <span><strong>{{ $campaign->progress_percentage }}%</strong> tercapai</span>
          <span>Sisa <strong>{{ $campaign->days_left }} hari</strong></span>
        </div>

        <a href="{{ route('donate', ['campaign_id' => $campaign->id]) }}" class="btn btn-warning btn-lg w-100 fw-bold text-dark shadow-sm py-3 mb-3">
          <i class="fas fa-heart text-danger me-2"></i> Donasi Sekarang
        </a>

        <div class="p-3 bg-light rounded-3 text-center small text-muted mb-3">
          <i class="fas fa-lock text-success me-1"></i> Pembayaran aman terenkripsi via Transfer Bank, QRIS, & Dompet Digital.
        </div>

        <div class="border-top pt-3">
          <h6 class="fw-bold small mb-2 text-dark">Informasi Penggalang Dana</h6>
          <div class="d-flex align-items-center gap-3">
            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="fw-semibold small text-dark">{{ $campaign->organizer_name }}</div>
              <small class="text-success"><i class="fas fa-check-circle"></i> Identitas Terverifikasi</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
