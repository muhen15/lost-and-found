<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lost & Found</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        /* NAVBAR */
        .navbar {
            background: #2563eb;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links a,
        .logout-btn {
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 14px;
        }

        .nav-links a:hover,
        .logout-btn:hover {
            background: rgba(255,255,255,0.15);
        }

        .logout-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 70px 7%;
        }

        .hero-content {
            max-width: 850px;
            margin: auto;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            opacity: 0.95;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary {
            background: white;
            color: #2563eb;
        }

        .btn-secondary {
            border: 1px solid white;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* CONTENT */
        .container {
            width: 86%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .section-title h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #6b7280;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.07);
            text-align: center;
        }

        .card-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .card a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 9px 16px;
            border-radius: 7px;
            text-decoration: none;
        }

        .card a:hover {
            background: #1d4ed8;
        }

        /* INFO */
        .info {
            margin-top: 35px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        }

        .info h2 {
            margin-bottom: 15px;
        }

        .info p {
            color: #6b7280;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            margin-top: 50px;
            background: #111827;
            color: #d1d5db;
            text-align: center;
            padding: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero h1 {
                font-size: 32px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
        .hero-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-top: 35px;
    }

    .hero-btn {
        width: 320px !important;
        height: 58px !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;

        background: #ffffff !important;
        color: #2563eb !important;

        border: none !important;
        border-radius: 10px !important;

        text-decoration: none !important;
        font-size: 20px !important;
        font-weight: bold !important;

        box-sizing: border-box;
    }

    .hero-btn:hover {
        background: #f1f5f9 !important;
        color: #1d4ed8 !important;
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            🔎Lost & Found
        </div>

        <div class="nav-links">

            <a href="{{ url('/') }}">Home</a>

            <a href="{{ route('lost-items.index') }}">
                Barang Hilang
            </a>

            <a href="{{ route('found-items.index') }}">
                Barang Ditemukan
            </a>

            @auth

                <a href="{{ route('lost-items.create') }}">
                    Lapor Hilang
                </a>

                <a href="{{ route('found-items.create') }}">
                    Lapor Ditemukan
                </a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}">
                    Login
                </a>

                <a href="{{ route('register') }}">
                    Register
                </a>

            @endauth

        </div>

    </nav>


    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <h1>Lost & Found</h1>

            <p>
                Platform untuk membantu mahasiswa dan pengguna
                melaporkan, mencari, serta menemukan kembali
                barang yang hilang di lingkungan kampus.
            </p>
    <div class="hero-buttons">

    <a href="{{ route('lost-items.index') }}" class="hero-btn">
        🔎 Cari Barang Hilang
    </a>

    <a href="{{ route('found-items.index') }}" class="hero-btn">
        📦 Lihat Barang Ditemukan
    </a>

</div>

        </div>

    </section>


    <!-- FITUR -->
    <main class="container">

        <div class="section-title">

            <h2>Layanan Menemukan Barang</h2>

            <p>
                Gunakan fitur berikut untuk membantu proses pencarian barang.
            </p>

        </div>


        <div class="cards">

            <!-- BARANG HILANG -->
            <div class="card">

                <div class="card-icon">
                    🔍
                </div>

                <h3>Barang Hilang</h3>

                <p>
                    Lihat daftar barang yang dilaporkan hilang
                    oleh pengguna.
                </p>

                <a href="{{ route('lost-items.index') }}">
                    Lihat Barang
                </a>

            </div>


            <!-- BARANG DITEMUKAN -->
            <div class="card">

                <div class="card-icon">
                    📦
                </div>

                <h3>Barang Ditemukan</h3>

                <p>
                    Lihat barang yang telah ditemukan
                    dan dilaporkan oleh pengguna.
                </p>

                <a href="{{ route('found-items.index') }}">
                    Lihat Barang
                </a>

            </div>


            <!-- LAPORAN -->
            <div class="card">

                <div class="card-icon">
                    📝
                </div>

                <h3>Buat Laporan</h3>

                <p>
                    Laporkan barang hilang atau barang yang
                    telah ditemukan.
                </p>

                @auth

                    <a href="{{ route('lost-items.create') }}">
                        Buat Laporan
                    </a>

                @else

                    <a href="{{ route('login') }}">
                        Login Dahulu
                    </a>

                @endauth

            </div>

        </div>


        <!-- INFORMASI -->
        <div class="info">

            <h2>Bagaimana Cara Menggunakan?</h2>

            <p>
                Pengguna dapat melihat daftar barang hilang dan
                barang ditemukan. Jika menemukan barang milik orang
                lain, pengguna dapat membuat laporan barang ditemukan.
                Jika kehilangan barang, pengguna dapat membuat laporan
                barang hilang setelah melakukan login.
            </p>

        </div>

    </main>


    <!-- FOOTER -->
    <footer>

        <p>
            &copy; {{ date('Y') }}  TemuBarang
            Barang Hilang dan Ditemukan.
        </p>

    </footer>

</body>
</html>