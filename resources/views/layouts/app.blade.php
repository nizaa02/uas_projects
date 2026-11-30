
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'QRISS') | QRISS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="app-container">

    {{-- Sidebar --}}
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-qr-code"></i>
            </div>
            <span>QRISS</span>
        </div>

        <div class="sidebar-menu">

            <p class="menu-label">MENU UTAMA</p>

            <a href="{{ route('dashboard') }}"
               class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dasbor</span>
            </a>

            <a href="{{ route('businesses.index') }}"
               class="menu-link {{ request()->routeIs('businesses.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i>
                <span>Data UMKM</span>
            </a>

            <p class="menu-label mt-4">MANAJEMEN USAHA</p>

            <a href="{{ route('businesses.index') }}"
               class="menu-link">
                <i class="bi bi-box-seam"></i>
                <span>Produk dan Persediaan</span>
            </a>

            <a href="#" class="menu-link">
                <i class="bi bi-receipt"></i>
                <span>Transaksi Penjualan</span>
            </a>

            <a href="#" class="menu-link">
                <i class="bi bi-qr-code-scan"></i>
                <span>Pembayaran QRIS</span>
            </a>

            <a href="#" class="menu-link">
                <i class="bi bi-wallet2"></i>
                <span>Pengeluaran</span>
            </a>

            <p class="menu-label mt-4">LAINNYA</p>

            <a href="#" class="menu-link">
                <i class="bi bi-bar-chart"></i>
                <span>Laporan</span>
            </a>

        </div>

    </aside>

    {{-- Konten Utama --}}
    <main class="main-content">

        {{-- Topbar --}}
        <header class="topbar">

            <div>
                <h5 class="mb-0 fw-bold">
                    @yield('page-heading', 'Dasbor')
                </h5>
            </div>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ Auth::user()->name }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i>
                            Profil
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </header>

        {{-- Isi Halaman --}}
        <section class="content-area">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
