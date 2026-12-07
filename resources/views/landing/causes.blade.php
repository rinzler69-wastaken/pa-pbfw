@extends('landing.layout.app')

@section('title', 'Daftar Program Donasi - Penggalangan Dana Online')

@section('content')
<!-- Page Header Banner -->
<div class="py-5 bg-secondary text-white text-center">
  <div class="container py-4">
    <h1 class="fw-bold mb-2">Program Penggalangan Dana</h1>
    <p class="text-white-50 mb-0">Pilih program yang ingin kamu bantu dan tebarkan senyuman kepada mereka</p>
  </div>
</div>

<div class="container py-5">
  <!-- Filter / Category pills -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom gap-3">
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('campaigns.index') }}"
         class="btn btn-sm rounded-pill px-3 {{ empty($activeCategory) ? 'btn-primary' : 'btn-outline-secondary' }}">
        Semua Kategori
      </a>
      @foreach($categories as $category)
        <a href="{{ route('campaigns.index', ['category' => $category->slug]) }}"
           class="btn btn-sm rounded-pill px-3 {{ $activeCategory === $category->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
          {{ $category->name }}
        </a>
      @endforeach
    </div>
    <div class="text-muted small">
      Menampilkan <strong>{{ $campaigns->count() }}</strong> program aktif
    </div>
  </div>

  <div class="row g-4">
    @forelse($campaigns as $campaign)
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
                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $campaign->progress_percentage }}%"></div>
              </div>
              <div class="d-flex justify-content-between small mt-2">
                <span class="text-primary fw-bold">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</span>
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
    @empty
      <div class="col-12">
        <div class="alert alert-light border text-center py-5">
          <p class="text-muted mb-2">Belum ada program aktif untuk kategori ini.</p>
          <a href="{{ route('campaigns.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">Lihat Semua Program</a>
        </div>
      </div>
    @endforelse
  </div>
</div>
@endsection
