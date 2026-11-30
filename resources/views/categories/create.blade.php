
@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-heading', 'Tambah Kategori')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Kategori</h3>
    <p class="text-muted">
        Tambahkan kategori untuk {{ $business->business_name }}.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('businesses.categories.store', $business->id) }}"
              method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">
                    Nama Kategori
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Makanan, Minuman, Pakaian"
                       required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Kategori
                </button>

                <a href="{{ route('businesses.categories.index', $business->id) }}"
                   class="btn btn-light border">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
