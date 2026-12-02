@extends('admin.layout.app')

@section('title', 'Buat Program Donasi Baru - Admin')
@section('page-title', 'Tambah Program Penggalangan Dana')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.campaigns.index') }}">Program Donasi</a></li>
<li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Formulir Kampanye Penggalangan Dana</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Program Kampanye <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" value="{{ old('title') }}" placeholder="Contoh: Bantu Operasi Tumor Balita di Kupang" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Donasi <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Target Dana (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="target_amount" value="{{ old('target_amount') }}" placeholder="Contoh: 50000000" min="100000" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Penggalang Dana <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="organizer_name" value="{{ old('organizer_name') }}" placeholder="Contoh: Yayasan Peduli Negeri" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Batas Waktu Penggalangan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="deadline" value="{{ old('deadline') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Foto Utama / Banner Program</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ringkasan Singkat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="summary" value="{{ old('summary') }}" placeholder="Ringkasan singkat 1-2 kalimat untuk kartu kampanye" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi & Cerita Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" rows="6" placeholder="Ceritakan latar belakang pasien/penerima bantuan, rincian biaya yang dibutuhkan, serta kontak yang dapat dihubungi..." required>{{ old('description') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Simpan Program</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
