<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QRISS - Kelola Usaha Lebih Mudah</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f3f9fe;
            color: #263849;
            min-height: 100vh;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
            box-shadow: 0 2px 12px rgba(50, 110, 160, 0.06);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #287fba;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #dceffc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-links a {
            text-decoration: none;
            padding: 11px 23px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .login {
            color: #318bc5;
            border: 1px solid #318bc5;
        }

        .login:hover {
            background: #edf7fd;
        }

        .register {
            color: white;
            background: #318bc5;
        }

        .register:hover {
            background: #246fa8;
        }

        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            padding: 65px 8%;
        }

        .hero-content {
            max-width: 570px;
        }

        .tagline {
            display: inline-block;
            background: #dceffc;
            color: #287fba;
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 49px;
            line-height: 1.2;
            color: #244c6a;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #318bc5;
        }

        .hero p {
            color: #718394;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-buttons a {
            text-decoration: none;
            padding: 14px 27px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-primary {
            background: #318bc5;
            color: white;
            box-shadow: 0 5px 15px rgba(49, 139, 197, 0.2);
        }

        .btn-primary:hover {
            background: #246fa8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            color: #318bc5;
            background: white;
            border: 1px solid #b9dcef;
        }

        .btn-secondary:hover {
            background: #e7f4fc;
        }

        .hero-visual {
            width: 420px;
            min-height: 370px;
            border-radius: 30px;
            background: linear-gradient(145deg, #dff1fc, #b9def3);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 30px;
        }

        .dashboard-card {
            width: 100%;
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(42, 104, 150, 0.12);
        }

        .dashboard-card h3 {
            color: #244c6a;
            font-size: 17px;
            margin-bottom: 7px;
        }

        .dashboard-card > p {
            font-size: 12px;
            color: #8a9baa;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #eff8fe;
            padding: 17px;
            border-radius: 13px;
            margin-bottom: 13px;
        }

        .stat-card small {
            color: #718394;
            font-size: 12px;
        }

        .stat-card h2 {
            color: #318bc5;
            font-size: 23px;
            margin-top: 5px;
        }

        .mini-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .mini-card {
            background: #f5f9fc;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }

        .mini-card .symbol {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .mini-card small {
            color: #718394;
        }

        .features {
            padding: 45px 8% 65px;
            text-align: center;
            background: white;
        }

        .features h2 {
            color: #244c6a;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .features > p {
            color: #718394;
            margin-bottom: 35px;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature {
            padding: 27px 20px;
            background: #f4f9fd;
            border-radius: 16px;
        }

        .feature-icon {
            font-size: 30px;
            margin-bottom: 13px;
        }

        .feature h3 {
            color: #315c7b;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .feature p {
            color: #718394;
            font-size: 13px;
            line-height: 1.7;
        }

        footer {
            background: #eaf5fc;
            padding: 22px;
            text-align: center;
            color: #718394;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 55px;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-visual {
                width: 100%;
                max-width: 420px;
            }

            .feature-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .navbar {
                padding: 17px 5%;
            }

            .logo {
                font-size: 21px;
            }

            .logo-icon {
                width: 35px;
                height: 35px;
            }

            .nav-links {
                gap: 7px;
            }

            .nav-links a {
                padding: 9px 12px;
                font-size: 12px;
            }

            .hero {
                padding: 45px 6%;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 14px;
            }

            .hero-visual {
                min-height: 320px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">▦</div>
            QRISS
        </div>

        <div class="nav-links">
            @auth
                <a href="{{ route('dashboard') }}" class="register">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="login">
                    Login
                </a>

                <a href="{{ route('register') }}" class="register">
                    Register
                </a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">
            <div class="tagline">
                Solusi Digital untuk UMKM
            </div>

            <h1>
                Kelola Usaha Jadi Lebih
                <span>Mudah!</span>
            </h1>

            <p>
                QRISS membantu pemilik UMKM mengelola transaksi
                QRIS, persediaan produk, pemasukan, pengeluaran,
                serta menghitung keuntungan usaha dalam satu aplikasi.
            </p>

            <div class="hero-buttons">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">
                        Mulai Sekarang
                    </a>

                    <a href="{{ route('login') }}" class="btn-secondary">
                        Saya Sudah Punya Akun
                    </a>
                @endauth
            </div>
        </div>

        <!-- Ilustrasi Dashboard -->
        <div class="hero-visual">
            <div class="dashboard-card">
                <h3>Ringkasan Usaha</h3>
                <p>Gambaran pengelolaan usaha Anda</p>

                <div class="stat-card">
                    <small>Total Pendapatan</small>
                    <h2>Rp 0</h2>
                </div>

                <div class="mini-cards">
                    <div class="mini-card">
                        <div class="symbol">📦</div>
                        <small>Persediaan</small>
                    </div>

                    <div class="mini-card">
                        <div class="symbol">📊</div>
                        <small>Laporan</small>
                    </div>

                    <div class="mini-card">
                        <div class="symbol">💳</div>
                        <small>Transaksi</small>
                    </div>

                    <div class="mini-card">
                        <div class="symbol">💰</div>
                        <small>Keuangan</small>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Fitur QRISS -->
    <section class="features">
        <h2>Fitur Utama QRISS</h2>

        <p>
            Semua kebutuhan pengelolaan usaha dalam satu tempat.
        </p>

        <div class="feature-list">

            <div class="feature">
                <div class="feature-icon">💳</div>
                <h3>Transaksi QRIS</h3>
                <p>
                    Membantu pencatatan transaksi pembayaran
                    menggunakan QRIS.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">📦</div>
                <h3>Manajemen Persediaan</h3>
                <p>
                    Mengelola data produk, kategori,
                    dan jumlah persediaan barang.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">📈</div>
                <h3>Laporan Keuangan</h3>
                <p>
                    Memantau pemasukan, pengeluaran,
                    serta keuntungan dan kerugian usaha.
                </p>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} QRISS. Kelola Usaha, Pantau Keuangan.
    </footer>

</body>
</html>
