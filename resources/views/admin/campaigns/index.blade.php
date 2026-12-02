@extends('admin.layout.app')

@section('title', 'Manajemen Program Donasi - Admin')
@section('page-title', 'Kelola Program Penggalangan Dana')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Program Donasi</li>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Semua Kampanye</h4>
                <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus me-1"></i> Buat Program Baru
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Program Donasi</th>
                                <th>Kategori</th>
                                <th>Target Dana</th>
                                <th>Terkumpul</th>
                                <th>Capaian</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaigns as $index => $campaign)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $campaign->title }}</strong>
                                        <br><small class="text-muted"><i class="ti ti-calendar me-1"></i> Batas: {{ $campaign->deadline->format('d M Y') }}</small>
                                    </td>
                                    <td><span class="badge {{ $campaign->category->badge_class ?? 'bg-primary' }}">{{ $campaign->category->name ?? 'Umum' }}</span></td>
                                    <td>Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</td>
                                    <td class="text-success fw-bold">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</td>
                                    <td style="width: 140px;">
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar {{ $campaign->progress_percentage >= 80 ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $campaign->progress_percentage }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ $campaign->progress_percentage }}%</small>
                                    </td>
                                    <td>
                                        @if($campaign->status === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($campaign->status === 'completed')
                                            <span class="badge bg-info text-dark">Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">Ditutup</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('campaigns.show', $campaign) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Lihat"><i class="ti ti-eye"></i></a>
                                        <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="ti ti-pencil"></i></a>
                                        <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus program ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="ti ti-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada program penggalangan dana.</td>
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
