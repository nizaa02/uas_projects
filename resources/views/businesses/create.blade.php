@extends('layouts.app')

@section('title', 'Tambah UMKM')
@section('page-heading', 'Tambah UMKM')

@section('content')

<div class="mb-4">
    <a href="{{ route('businesses.index') }}"
       class="text-decoration-none text-primary">
        <i class="bi bi-arrow-left"></i> Kembali ke Data UMKM
    </a>

    <h3 class="fw-bold mt-3 mb-1">Tambah UMKM</h3>
    <p class="text-muted">
        Lengkapi informasi usaha yang ingin kamu kelola.
    </p>
</div>

<div class="stat-card">
    <form action="{{ route('businesses.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Usaha <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="business_name"
                   class="form-control @error('business_name') is-invalid @enderror"
                   placeholder="Contoh: Nidza Store"
                   value="{{ old('business_name') }}"
                   required>

            @error('business_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat Usaha</label>

            <textarea name="address"
                      class="form-control @error('address') is-invalid @enderror"
                      rows="3"
                      placeholder="Masukkan alamat usaha">{{ old('address') }}</textarea>

            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nomor Telepon</label>

            <input type="text"
                   name="phone"
                   class="form-control @error('phone') is-invalid @enderror"
                   placeholder="Contoh: 081234567890"
                   value="{{ old('phone') }}">

            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi Usaha</label>

            <textarea name="description"
                      class="form-control @error('description') is-invalid @enderror"
                      rows="4"
                      placeholder="Ceritakan secara singkat tentang usaha kamu">{{ old('description') }}</textarea>

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('businesses.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>
                Simpan UMKM
            </button>
        </div>

    </form>
</div>

@endsection
