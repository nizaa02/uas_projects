
@extends('layouts.app')

@section('title', 'Detail UMKM')
@section('page-heading', 'Detail UMKM')

@section('content')

<div class="mb-4">
    <a href="{{ route('businesses.index') }}"
       class="text-decoration-none text-primary">
        <i class="bi bi-arrow-left"></i> Kembali ke Data UMKM
    </a>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Detail UMKM</h3>
        <p class="text-muted mb-0">
            Informasi lengkap mengenai usaha kamu.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('businesses.categories.index', $business->id) }}"
           class="btn btn-primary">
            <i class="bi bi-tags me-2"></i>
            Kelola Kategori
        </a>

        <a href="{{ route('businesses.edit', $business->id) }}"
           class="btn btn-warning">
            <i class="bi bi-pencil-square me-2"></i>
            Edit UMKM
        </a>
    </div>
</div>

<div class="stat-card">

    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stat-icon icon-blue">
            <i class="bi bi-shop"></i>
        </div>

        <div>
            <h4 class="fw-bold mb-1">
                {{ $business->business_name }}
            </h4>
            <p class="text-muted mb-0">Informasi Usaha</p>
        </div>
    </div>

    <hr>

    <div class="row g-4">

        <div class="col-md-6">
            <label class="text-muted mb-2">Nama Usaha</label>
            <h6 class="fw-semibold">{{ $business->business_name }}</h6>
        </div>

        <div class="col-md-6">
            <label class="text-muted mb-2">Nomor Telepon</label>
            <h6 class="fw-semibold">
                {{ $business->phone ?? 'Belum diisi' }}
            </h6>
        </div>

        <div class="col-12">
            <label class="text-muted mb-2">Alamat Usaha</label>
            <h6 class="fw-semibold">
                {{ $business->address ?? 'Belum diisi' }}
            </h6>
        </div>

        <div class="col-12">
            <label class="text-muted mb-2">Deskripsi Usaha</label>
            <p class="mb-0">
                {{ $business->description ?? 'Belum ada deskripsi usaha.' }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted mb-2">Tanggal Dibuat</label>
            <h6 class="fw-semibold">
                {{ $business->created_at ? $business->created_at->format('d-m-Y H:i') : '-' }}
            </h6>
        </div>

        <div class="col-md-6">
            <label class="text-muted mb-2">Terakhir Diperbarui</label>
            <h6 class="fw-semibold">
                {{ $business->updated_at ? $business->updated_at->format('d-m-Y H:i') : '-' }}
            </h6>
        </div>

    </div>

</div>

@endsection
