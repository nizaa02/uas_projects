@extends('layouts.app')

@section('title', 'Dasbor')
@section('page-heading', 'Dasbor')

@section('content')

<!-- SAMBUTAN -->
<div class="welcome-section">

    <div>
        <h3>Dasbor QRISS</h3>
        <p>
            Kelola usaha dan pantau perkembangan bisnis kamu dengan mudah.
        </p>
    </div>

    <div class="date-info">
        <i class="bi bi-calendar3"></i>
        {{ now()->translatedFormat('d F Y') }}
    </div>

</div>


<!-- RINGKASAN -->
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon icon-blue">
                <i class="bi bi-cash-stack"></i>
            </div>

            <p>Total Pendapatan</p>
            <h4>Rp0</h4>
            <small>Belum ada transaksi</small>

        </div>
    </div>


    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon icon-green">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <p>Total Keuntungan</p>
            <h4>Rp0</h4>
            <small>Belum ada perhitungan</small>

        </div>
    </div>


    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon icon-orange">
                <i class="bi bi-box-seam"></i>
            </div>

            <p>Total Produk</p>
            <h4>0</h4>
            <small>Produk terdaftar</small>

        </div>
    </div>


    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon icon-purple">
                <i class="bi bi-receipt"></i>
            </div>

            <p>Total Transaksi</p>
            <h4>0</h4>
            <small>Transaksi tercatat</small>

        </div>
    </div>

</div>


<!-- MENU PINTASAN -->
<div class="section-heading">
    <h5>Menu Pintasan</h5>
    <p>Pilih menu untuk mulai mengelola usaha kamu.</p>
</div>


<div class="row g-4">

   <div class="col-md-6 col-xl-4">
        <a href="{{ route('businesses.index') }}"
            class="quick-card-link">

            <div class="quick-card">

                <div class="quick-icon icon-blue">
                    <i class="bi bi-shop"></i>
                </div>

                <h6>Data UMKM</h6>

                <p>
                    Tambahkan dan kelola informasi usaha yang kamu miliki.
                </p>

            </div>

        </a>
    </div>


    <div class="col-md-6 col-xl-4">
        <div class="quick-card">

            <div class="quick-icon icon-green">
                <i class="bi bi-box-seam"></i>
            </div>

            <h6>Produk dan Persediaan</h6>

            <p>
                Kelola produk, kategori, harga jual, modal,
                dan jumlah persediaan.
            </p>

        </div>
    </div>


    <div class="col-md-6 col-xl-4">
        <div class="quick-card">

            <div class="quick-icon icon-purple">
                <i class="bi bi-qr-code"></i>
            </div>

            <h6>Transaksi QRIS</h6>

            <p>
                Catat dan pantau pembayaran QRIS dari pelanggan.
            </p>

        </div>
    </div>

</div>


<!-- INFORMASI -->
<div class="info-card mt-4">

    <div class="info-icon">
        <i class="bi bi-lightbulb"></i>
    </div>

    <div>
        <h6>Mulai Kelola Usahamu!</h6>

        <p>
            Lengkapi informasi UMKM terlebih dahulu agar kamu bisa
            mulai mencatat produk, transaksi, pemasukan, dan
            pengeluaran usaha.
        </p>
    </div>

</div>

@endsection
