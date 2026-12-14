@extends('landing.layout.app')

@section('title', 'Bukti Kwitansi Donasi #KW-' . str_pad($donation->id, 4, '0', STR_PAD_LEFT))

@section('styles')
<style>
  .receipt-print-header,
  .receipt-print-footer {
    display: none;
  }

  @media print {
    @page {
      size: A4;
      margin: 14mm;
    }

    body {
      background: #ffffff !important;
      color: #1e293b !important;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    * {
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    header,
    footer.footer,
    .receipt-actions,
    .alert {
      display: none !important;
    }

    .receipt-page-wrapper {
      background: #ffffff !important;
      padding: 0 !important;
      margin: 0 !important;
    }

    .receipt-page-wrapper .container,
    .receipt-page-wrapper .row,
    .receipt-page-wrapper .col-lg-8 {
      max-width: 100% !important;
      width: 100% !important;
      padding: 0 !important;
      margin: 0 !important;
    }

    .receipt-card {
      box-shadow: none !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px !important;
      padding: 28px !important;
    }

    .receipt-print-header {
      display: flex !important;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #f1f5f9;
      padding-bottom: 16px;
      margin-bottom: 20px;
    }

    .receipt-info-grid {
      display: flex !important;
      flex-wrap: nowrap !important;
      gap: 12px !important;
      margin-left: 0 !important;
      margin-right: 0 !important;
    }

    .receipt-info-grid > div {
      flex: 1 1 0 !important;
      width: auto !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
    }

    .receipt-print-footer {
      display: block !important;
      border-top: 1px solid #e2e8f0;
      padding-top: 16px;
      margin-top: 24px;
      font-size: 12px;
      color: #64748b;
    }
  }
</style>
@endsection

@section('content')
<div class="py-5 bg-light receipt-page-wrapper">
  <div class="container py-3">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white receipt-card">
          <!-- Print-only Organization Letterhead -->
          <div class="receipt-print-header">
            <div>
              <img src="{{ asset('landing-assets/images/logo.svg') }}" alt="Fundrays" style="max-height: 38px;">
            </div>
            <div class="text-end" style="font-size: 11px; color: #64748b; line-height: 1.5;">
              <div class="fw-semibold text-dark">RoyalHeart — Platform Penggalangan Dana</div>
              <div>Jl. Pemuda Kemanusiaan No. 7, Jakarta</div>
              <div>bantuan@donasi.id &middot; +62 812-3456-7890</div>
            </div>
          </div>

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

          <div class="row g-3 mb-4 receipt-info-grid">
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
                <div class="fw-bold text-dark text-uppercase">
                  {{ $donation->midtrans_payment_type ? str_replace('_', ' ', $donation->midtrans_payment_type) : $donation->payment_method }}
                </div>
                @if($donation->midtrans_order_id)
                  <small class="text-muted d-block">Order ID: <code>{{ $donation->midtrans_order_id }}</code></small>
                @else
                  <small class="text-muted">Dicatat oleh sistem penggalangan dana</small>
                @endif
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
                  <td class="text-end fw-bold fs-5" style="color: #FF6D12;">
                    Rp {{ number_format($donation->amount, 0, ',', '.') }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          @if($donation->status === 'pending' && $donation->snap_token && $midtransConfigured)
            <div class="p-3 mb-4 rounded-3 border border-warning bg-warning bg-opacity-10 d-flex flex-wrap justify-content-between align-items-center gap-3 receipt-actions">
              <div>
                <div class="fw-bold text-dark">Selesaikan Pembayaran via Midtrans</div>
                <small class="text-muted">Pilih QRIS, Virtual Account, E-Wallet, atau Kartu melalui popup pembayaran aman Midtrans.</small>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" id="payWithMidtransBtn" class="btn btn-primary fw-semibold">
                  <i class="fas fa-credit-card me-1"></i> Bayar Sekarang
                </button>
                <form action="{{ route('donate.receipt.sync', $donation) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt me-1"></i> Cek Status
                  </button>
                </form>
              </div>
            </div>
          @endif

          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top receipt-actions">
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

          <!-- Print-only Official Receipt Footer -->
          <div class="receipt-print-footer">
            <div class="d-flex justify-content-between align-items-start gap-3">
              <div>
                <div class="fw-semibold text-dark mb-1">100% Terverifikasi &mdash; Lembaga Amal Resmi</div>
                <div>Dokumen ini merupakan bukti donasi resmi yang diterbitkan secara elektronik oleh sistem RoyalHeart dan sah tanpa tanda tangan basah.</div>
              </div>
              <div class="text-end text-nowrap">
                <div class="fw-semibold text-dark">Hubungi Kami</div>
                <div>bantuan@donasi.id</div>
                <div>+62 812-3456-7890</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@if($donation->status === 'pending' && $donation->snap_token && $midtransConfigured)
@section('scripts')
<script src="{{ $snapJsUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const payBtn = document.getElementById('payWithMidtransBtn');
  if (!payBtn || typeof window.snap === 'undefined') return;

  function syncMidtransStatus() {
    return fetch('{{ route('donate.receipt.sync', $donation) }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })
    .catch(function () {})
    .finally(function () {
      window.location.reload();
    });
  }

  function openSnap() {
    window.snap.pay('{{ $donation->snap_token }}', {
      onSuccess: function () {
        syncMidtransStatus();
      },
      onPending: function () {
        syncMidtransStatus();
      },
      onError: function () {
        alert('Pembayaran gagal diproses. Silakan coba lagi.');
      },
      onClose: function () {
        // User closed popup without finishing; keep button available
      }
    });
  }

  payBtn.addEventListener('click', openSnap);

  @if(session('open_snap'))
    openSnap();
  @endif
});
</script>
@endsection
@endif
