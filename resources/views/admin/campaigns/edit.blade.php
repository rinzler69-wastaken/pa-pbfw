@extends('admin.layout.app')

@section('title', 'Edit Program Donasi - Admin')
@section('page-title', 'Edit Program Penggalangan Dana')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.campaigns.index') }}">Program Donasi</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Edit Kampanye: {{ $campaign->title }}</h4>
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

                <form action="{{ route('admin.campaigns.update', $campaign) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Program Kampanye <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" value="{{ old('title', $campaign->title) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori Donasi <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) old('category_id', $campaign->category_id) === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Target Dana (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="target_amount" value="{{ old('target_amount', $campaign->target_amount) }}" min="100000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="completed" {{ old('status', $campaign->status) === 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="closed" {{ old('status', $campaign->status) === 'closed' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Penggalang Dana <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="organizer_name" value="{{ old('organizer_name', $campaign->organizer_name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Batas Waktu <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="deadline" value="{{ old('deadline', $campaign->deadline->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ganti Foto Program (Opsional)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ringkasan Singkat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="summary" value="{{ old('summary', $campaign->summary) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi & Cerita Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" rows="6" required>{{ old('description', $campaign->description) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Perbarui Program</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
