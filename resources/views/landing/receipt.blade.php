@extends('landing.layout.app')

@section('title', 'Bukti Kwitansi Donasi #KW-' . str_pad($donation->id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="py-5 bg-light">
  <div class="container py-3">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
          <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-4 mb-4 gap-3">
            <div>
              <span class="badge bg-primary px-3 py-2 text-uppercase mb-2">Bukti Kwitansi Donasi</span>
              <h3 class="fw-bold mb-1">#KW-{{ str_pad($donation->id, 4, '0', STR_PAD_LEFT) }}</h3>
              <p class="text-muted small mb-0">Tanggal Transaksi: {{ $donation->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <div class="text-md-end">
              @if($donation->status === 'verified')
                <span class="badge bg-success fs-6 px-3 py-2">Terverifikasi / Berhasil</span>
              @elseif($donation->status === 'rejected')
                <span class="badge bg-danger fs-6 px-3 py-2">Ditolak</span>
              @else
                <span class="badge bg-warning text-dark fs-6 px-3 py-2">Menunggu Verifikasi Admin</span>
              @endif
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="p-3 bg-light rounded-3 h-100">
                <small class="text-muted d-block mb-1">Informasi Donatur</small>
                <div class="fw-bold text-dark">{{ $donation->display_name }}</div>
                <div class="small text-muted">{{ $donation->donor_email }}</div>
                @if($donation->donor_phone)
                  <div class="small text-muted">{{ $donation->donor_phone }}</div>
                @endif
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 bg-light rounded-3 h-100">
                <small class="text-muted d-block mb-1">Metode Pembayaran</small>
                <div class="fw-bold text-dark text-uppercase">{{ $donation->payment_method }}</div>
                <small class="text-muted">Dicatat oleh sistem penggalangan dana</small>
              </div>
            </div>
          </div>

          <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Program Penggalangan Dana</th>
                  <th class="text-end" style="width: 200px;">Nominal Donasi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="fw-semibold text-dark">{{ $donation->campaign->title ?? '-' }}</div>
                    @if($donation->notes)
                      <small class="text-muted d-block mt-1">Pesan/Doa: "{{ $donation->notes }}"</small>
                    @endif
                  </td>
                  <td class="text-end fw-bold text-primary fs-5">
                    Rp {{ number_format($donation->amount, 0, ',', '.') }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Cetak / Simpan PDF
              </button>
              <form action="{{ route('donate.receipt.email', $donation) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-envelope me-1"></i> Kirim Bukti ke Email
                </button>
              </form>
            </div>
            <a href="{{ route('campaigns.index') }}" class="btn btn-outline-primary">
              Kembali ke Program Donasi
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
