@extends('layouts.app')

@section('title', 'Data UMKM')
@section('page-heading', 'Data UMKM')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data UMKM</h3>
        <p class="text-muted mb-0">
            Kelola seluruh usaha yang kamu miliki.
        </p>
    </div>

    <a href="{{ route('businesses.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah UMKM
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="stat-card mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <p class="text-muted mb-1">Total UMKM</p>
            <h3 class="fw-bold mb-0">{{ $businesses->count() }}</h3>
        </div>
        <div class="stat-icon icon-blue">
            <i class="bi bi-shop"></i>
        </div>
    </div>
</div>

<div class="stat-card">
    <h5 class="fw-bold mb-3">Daftar Usaha</h5>

    @forelse($businesses as $business)
        <div class="border rounded-3 p-3 mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold mb-1">
                        {{ $business->business_name }}
                    </h6>

                    <p class="text-muted mb-1">
                        <i class="bi bi-geo-alt me-1"></i>
                        {{ $business->address ?? 'Alamat belum diisi' }}
                    </p>

                    <p class="text-muted mb-0">
                        <i class="bi bi-telephone me-1"></i>
                        {{ $business->phone ?? 'Nomor telepon belum diisi' }}
                    </p>
                </div>

                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('businesses.show', $business->id) }}"
                       class="btn btn-sm btn-info text-white">
                        Detail
                    </a>

                    <a href="{{ route('businesses.edit', $business->id) }}"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('businesses.destroy', $business->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus UMKM ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-shop-window display-4 text-muted"></i>
            <h6 class="fw-bold mt-3">Belum Ada Data UMKM</h6>
            <p class="text-muted">
                Tambahkan usaha pertamamu untuk mulai menggunakan QRISS.
            </p>
            <a href="{{ route('businesses.create') }}"
               class="btn btn-primary">
                Tambah UMKM
            </a>
        </div>
    @endforelse
</div>

@endsection
