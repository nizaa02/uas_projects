
@extends('layouts.app')

@section('title', 'Dasbor')
@section('page-heading', 'Dasbor')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Selamat Datang di QRISS!</h3>
    <p class="text-muted mb-0">
        Kelola usaha dan pantau aktivitas bisnis kamu dengan mudah.
    </p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total UMKM</p>
                    <h3 class="fw-bold mb-0">0</h3>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-shop"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total Produk</p>
                    <h3 class="fw-bold mb-0">0</h3>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total Transaksi</p>
                    <h3 class="fw-bold mb-0">0</h3>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total Pendapatan</p>
                    <h3 class="fw-bold mb-0">Rp0</h3>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="mb-3">
    <h5 class="fw-bold">Menu Utama</h5>
    <p class="text-muted">Pilih menu untuk mengelola usaha kamu.</p>
</div>

<div class="row g-4">

    <div class="col-md-4">
        <a href="{{ route('businesses.index') }}"
           class="quick-card-link">
            <div class="stat-card h-100">
                <div class="stat-icon icon-blue mb-3">
                    <i class="bi bi-shop"></i>
                </div>
                <h5 class="fw-bold">Data UMKM</h5>
                <p class="text-muted mb-0">
                    Tambah dan kelola informasi usaha kamu.
                </p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('businesses.index') }}"
           class="quick-card-link">
            <div class="stat-card h-100">
                <div class="stat-icon icon-blue mb-3">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h5 class="fw-bold">Produk dan Persediaan</h5>
                <p class="text-muted mb-0">
                    Kelola produk dan pantau stok barang.
                </p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <div class="stat-card h-100">
            <div class="stat-icon icon-blue mb-3">
                <i class="bi bi-qr-code"></i>
            </div>
            <h5 class="fw-bold">Transaksi QRIS</h5>
            <p class="text-muted mb-0">
                Pantau pembayaran dan riwayat transaksi.
            </p>
        </div>
    </div>

</div>

@endsection
