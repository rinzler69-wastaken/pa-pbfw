@extends('admin.layout.app')

@section('title', 'Admin Dashboard - Penggalangan Dana Online')
@section('page-title', 'Ringkasan Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Metric Cards Row -->
<div class="row">
    <div class="col-md-6 col-lg-3">
        <div class="card report-card">
            <div class="card-body">
                <div class="row d-flex justify-content-between">
                    <div class="col">
                        <p class="text-dark mb-0 fw-semibold">Total Dana Terhimpun</p>
                        <h3 class="my-2 text-primary font-22 fw-bold">Rp {{ number_format($totalCollected, 0, ',', '.') }}</h3>
                        <p class="mb-0 text-truncate text-muted">Akumulasi seluruh kampanye</p>
                    </div>
                    <div class="col-auto align-self-center">
                        <div class="report-main-icon bg-light-alt rounded-circle p-2 text-primary">
                            <i class="ti ti-currency-dollar font-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card report-card">
            <div class="card-body">
                <div class="row d-flex justify-content-between">
                    <div class="col">
                        <p class="text-dark mb-0 fw-semibold">Program Kampanye Aktif</p>
                        <h3 class="my-2 text-dark font-22 fw-bold">{{ $activeCampaignsCount }} Program</h3>
                        <p class="mb-0 text-truncate text-muted">Sedang berjalan di portal</p>
                    </div>
                    <div class="col-auto align-self-center">
                        <div class="report-main-icon bg-light-alt rounded-circle p-2 text-success">
                            <i class="ti ti-heart-handshake font-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card report-card">
            <div class="card-body">
                <div class="row d-flex justify-content-between">
                    <div class="col">
                        <p class="text-dark mb-0 fw-semibold">Donasi Terverifikasi</p>
                        <h3 class="my-2 text-dark font-22 fw-bold">{{ number_format($totalDonors, 0, ',', '.') }} Transaksi</h3>
                        <p class="mb-0 text-truncate text-muted">Tercatat & terkonfirmasi</p>
                    </div>
                    <div class="col-auto align-self-center">
                        <div class="report-main-icon bg-light-alt rounded-circle p-2 text-warning">
                            <i class="ti ti-users font-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card report-card">
            <div class="card-body">
                <div class="row d-flex justify-content-between">
                    <div class="col">
                        <p class="text-dark mb-0 fw-semibold">Menunggu Verifikasi</p>
                        <h3 class="my-2 text-danger font-22 fw-bold">{{ $pendingDonationsCount }} Donasi</h3>
                        <p class="mb-0 text-truncate text-muted">Perlu konfirmasi mutasi bank</p>
                    </div>
                    <div class="col-auto align-self-center">
                        <div class="report-main-icon bg-light-alt rounded-circle p-2 text-danger">
                            <i class="ti ti-clock-hour-4 font-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Row -->
<div class="row mt-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Transaksi Donasi Masuk Terbaru</h4>
                <a href="{{ route('admin.donations.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>ID Donasi</th>
                                <th>Nama Donatur</th>
                                <th>Program Donasi</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDonations as $donation)
                                <tr>
                                    <td><code>#DON-{{ str_pad($donation->id, 4, '0', STR_PAD_LEFT) }}</code></td>
                                    <td><strong>{{ $donation->display_name }}</strong></td>
                                    <td>{{ \Illuminate\Support\Str::limit($donation->campaign->title ?? '-', 32) }}</td>
                                    <td class="text-primary fw-semibold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-light text-dark border text-uppercase">{{ $donation->payment_method }}</span></td>
                                    <td>
                                        @if($donation->status === 'verified')
                                            <span class="badge bg-success">Berhasil</span>
                                        @elseif($donation->status === 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi donasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Status -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Aksi Cepat Admin</h4>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary py-2 text-start">
                        <i class="ti ti-plus me-2"></i> Tambah Program Donasi Baru
                    </a>
                    <a href="{{ route('admin.donations.index', ['status' => 'pending']) }}" class="btn btn-outline-secondary py-2 text-start">
                        <i class="ti ti-checklist me-2"></i> Verifikasi Donasi Tertunda ({{ $pendingDonationsCount }})
                    </a>
                    <a href="{{ route('campaigns.index') }}" target="_blank" class="btn btn-outline-info py-2 text-start">
                        <i class="ti ti-eye me-2"></i> Preview Halaman Donasi Publik
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
