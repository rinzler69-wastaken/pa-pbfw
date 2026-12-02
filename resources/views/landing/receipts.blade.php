@extends('landing.layout.app')

@section('title', 'Cek Bukti Kwitansi Donasi')

@section('content')
<div class="py-5 bg-light">
  <div class="container py-3">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
          <div class="text-center mb-4">
            <span class="badge bg-primary px-3 py-2 text-uppercase mb-2">Riwayat & Kwitansi</span>
            <h3 class="fw-bold">Cek Bukti Kwitansi Donasi</h3>
            <p class="text-muted small">Masukkan alamat email yang Anda gunakan saat berdonasi untuk melihat dan mencetak kwitansi.</p>
          </div>

          <form action="{{ route('donate.receipts') }}" method="GET" class="mb-4">
            <div class="input-group input-group-lg">
              <input type="email" name="email" class="form-control" placeholder="Masukkan email donatur..." value="{{ $email }}" required>
              <button class="btn btn-primary px-4" type="submit">
                <i class="fas fa-search me-1"></i> Cari Kwitansi
              </button>
            </div>
          </form>

          @if($email)
            @if($donations->isEmpty())
              <div class="alert alert-light border text-center py-4 mb-0">
                <p class="text-muted mb-0">Tidak ditemukan transaksi donasi untuk email <strong>{{ $email }}</strong>.</p>
              </div>
            @else
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>No. Kwitansi</th>
                      <th>Program</th>
                      <th>Nominal</th>
                      <th>Status</th>
                      <th class="text-end">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($donations as $donation)
                      <tr>
                        <td><code>#KW-{{ str_pad($donation->id, 4, '0', STR_PAD_LEFT) }}</code></td>
                        <td>{{ \Illuminate\Support\Str::limit($donation->campaign->title ?? '-', 35) }}</td>
                        <td class="fw-bold text-primary">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                        <td>
                          @if($donation->status === 'verified')
                            <span class="badge bg-success">Berhasil</span>
                          @elseif($donation->status === 'rejected')
                            <span class="badge bg-danger">Ditolak</span>
                          @else
                            <span class="badge bg-warning text-dark">Pending</span>
                          @endif
                        </td>
                        <td class="text-end">
                          <a href="{{ route('donate.receipt', $donation) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-receipt me-1"></i> Lihat Kwitansi
                          </a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
