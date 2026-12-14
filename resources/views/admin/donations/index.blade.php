@extends('admin.layout.app')

@section('title', 'Riwayat Transaksi Donasi - Admin')
@section('page-title', 'Kelola Transaksi & Riwayat Donasi')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Riwayat Donasi</li>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Transaksi Masuk</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.donations.index') }}" class="btn btn-sm {{ empty($status) ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                    <a href="{{ route('admin.donations.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">Pending</a>
                    <a href="{{ route('admin.donations.index', ['status' => 'verified']) }}" class="btn btn-sm {{ $status === 'verified' ? 'btn-success' : 'btn-outline-secondary' }}">Berhasil</a>
                    <a href="{{ route('admin.donations.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">Ditolak</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Waktu</th>
                                <th>Donatur</th>
                                <th>Program Tujuan</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($donations as $donation)
                                <tr>
                                    <td>
                                        <code>#DON-{{ str_pad($donation->id, 4, '0', STR_PAD_LEFT) }}</code>
                                        @if($donation->midtrans_order_id)
                                            <br><small class="text-muted">{{ $donation->midtrans_order_id }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $donation->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <strong>{{ $donation->display_name }}</strong>
                                        <br><small class="text-muted">{{ $donation->donor_email }}</small>
                                    </td>
                                    <td>{{ $donation->campaign->title ?? '-' }}</td>
                                    <td class="text-primary fw-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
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
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('donate.receipt', $donation) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Lihat Kwitansi"><i class="ti ti-receipt"></i></a>
                                        @if($donation->status === 'pending')
                                            <form action="{{ route('admin.donations.verify', $donation) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success" title="Verifikasi Terima"><i class="ti ti-check"></i></button>
                                            </form>
                                            <form action="{{ route('admin.donations.reject', $donation) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak"><i class="ti ti-x"></i></button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi donasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
