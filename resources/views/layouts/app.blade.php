<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dasbor') | QRISS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-qr-code"></i>
            </div>
            <span>QRISS</span>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="sidebar-menu">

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

            <a href="#" class="menu-link">
                <i class="bi bi-box-seam"></i>
                <span>Produk dan Persediaan</span>
            </a>

            <a href="#" class="menu-link">
                <i class="bi bi-receipt"></i>
                <span>Transaksi</span>
            </a>

            <a href="#" class="menu-link">
                <i class="bi bi-wallet2"></i>
                <span>Keuangan</span>
            </a>

            <a href="#" class="menu-link">
                <i class="bi bi-bar-chart"></i>
                <span>Laporan</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-label">PENGATURAN</div>

            <a href="#" class="menu-link">
                <i class="bi bi-gear"></i>
                <span>Pengaturan Akun</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="menu-link logout-link">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- BAGIAN ATAS -->
        <header class="topbar">

            <div class="topbar-title">
                <h6>@yield('page-heading', 'Dasbor')</h6>
                <small>Selamat datang kembali di QRISS</small>
            </div>

            <div class="user-profile">

                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>Pengelola Usaha</small>
                </div>

            </div>

        </header>

        <!-- ISI HALAMAN -->
        <section class="content-area">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
