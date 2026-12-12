
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analitik | Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --maroon: #8e1c1c;
            --dark-maroon: #681414;
            --pink: #fff0f0;
            --background: #fcfafb;
            --white: #ffffff;
            --text: #352a30;
            --muted: #958992;
            --border: #eee7eb;
            --green: #26845b;
            --orange: #d28a38;
            --purple: #8762a9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 240px;
            padding: 26px 17px;
            background: white;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        .brand {
            display: block;
            padding: 0 10px;
            margin-bottom: 35px;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: var(--maroon);
        }

        .brand small {
            display: block;
            margin-top: 5px;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 400;
            color: var(--muted);
        }

        .nav-title {
            padding: 10px;
            color: #a0959b;
            font-size: 10px;
            letter-spacing: 1.4px;
            font-weight: 700;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #655861;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--pink);
            color: var(--maroon);
        }

        .nav-link.active {
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 8px;
            border-top: 1px solid var(--border);
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            overflow: hidden;
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .admin-info h4 {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-info p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .logout-btn {
            width: 100%;
            padding: 11px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: #766a72;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: var(--pink);
            color: var(--maroon);
        }

        /* MAIN */
        .main {
            margin-left: 240px;
            padding: 30px 38px 50px;
            min-height: 100vh;
        }

        .mobile-header {
            display: none;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 45px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            color: var(--muted);
        }

        .topbar-avatar {
            width: 35px;
            height: 35px;
            min-width: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--pink);
            color: var(--maroon);
            font-weight: 700;
            overflow: hidden;
            flex-shrink: 0;
        }

        .topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(120deg, #8e1c1c, #681414);
            border-radius: 15px;
            padding: 27px 30px;
            color: white;
            margin-bottom: 27px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::after {
            content: '\f201';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 85px;
            opacity: .12;
        }

        .welcome-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            font-size: 12px;
            opacity: .85;
            line-height: 1.7;
            max-width: 550px;
        }

        /* SECTION */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
            gap: 10px;
        }

        .section-heading h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .section-heading span {
            font-size: 11px;
            color: var(--muted);
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px;
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(80, 30, 40, .05);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .icon-maroon {
            background: var(--pink);
            color: var(--maroon);
        }

        .icon-green {
            background: #eaf7ef;
            color: var(--green);
        }

        .icon-orange {
            background: #fff5e9;
            color: var(--orange);
        }

        .icon-purple {
            background: #f1eef5;
            color: var(--purple);
        }

        .stat-info {
            min-width: 0;
        }

        .stat-info p {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .stat-info h2 {
            font-size: 22px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* CHARTS */
        .chart-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
            margin-bottom: 25px;
        }

        .chart-grid-bottom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            min-width: 0;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 14px;
            font-weight: 700;
        }

        .panel-header p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .panel-header i {
            color: var(--maroon);
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 280px;
        }

        .chart-container.small {
            height: 260px;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        th {
            text-align: left;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #f4eff1;
            font-size: 11px;
            color: #655861;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fdfafb;
        }

        .story-title {
            color: var(--text);
            font-weight: 700;
            line-height: 1.5;
        }

        .like-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--maroon);
            font-weight: 700;
        }

        .genre-list {
            display: flex;
            flex-direction: column;
        }

        .genre-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f4eff1;
        }

        .genre-item:last-child {
            border-bottom: none;
        }

        .genre-name {
            font-size: 12px;
            font-weight: 600;
        }

        .genre-total {
            background: var(--pink);
            color: var(--maroon);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 30px 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-state i {
            display: block;
            font-size: 25px;
            margin-bottom: 10px;
            opacity: .5;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            padding: 20px 0 10px;
        }

        .overlay {
            display: none;
        }

        .mobile-bottom {
            display: none;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .chart-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 900px) {
            .main {
                padding: 27px 25px 45px;
            }

            .chart-grid,
            .chart-grid-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(30, 15, 20, .4);
                z-index: 999;
            }

            .main {
                margin-left: 0;
                padding: 0 17px 95px;
            }

            .mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 17px 0;
                margin-bottom: 22px;
                border-bottom: 1px solid var(--border);
            }

            .mobile-brand {
                font-family: 'Playfair Display', serif;
                color: var(--maroon);
                font-size: 21px;
                font-weight: 700;
            }

            .menu-toggle {
                border: none;
                background: white;
                color: var(--maroon);
                font-size: 20px;
                padding: 7px;
                cursor: pointer;
            }

            .topbar {
                display: none;
            }

            .page-heading {
                margin-bottom: 19px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .page-heading p {
                font-size: 11px;
                line-height: 1.6;
            }

            .welcome-card {
                padding: 23px 20px;
                margin-bottom: 23px;
            }

            .welcome-card h2 {
                font-size: 20px;
                max-width: 240px;
            }

            .welcome-card p {
                font-size: 11px;
                max-width: 260px;
            }

            .welcome-card::after {
                right: 15px;
                font-size: 55px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 11px;
                margin-bottom: 25px;
            }

            .stat-card {
                padding: 15px;
            }

            .panel {
                padding: 16px;
            }

            .chart-container {
                height: 240px;
            }

            .chart-container.small {
                height: 230px;
            }

            .mobile-bottom {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 66px;
                background: white;
                border-top: 1px solid var(--border);
                justify-content: space-around;
                align-items: center;
                z-index: 900;
                padding: 5px 3px;
            }

            .mobile-bottom a {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                color: var(--muted);
                font-size: 9px;
                flex: 1;
            }

            .mobile-bottom a i {
                font-size: 17px;
            }

            .mobile-bottom a.active {
                color: var(--maroon);
                font-weight: 700;
            }
        }

        @media (min-width: 769px) {
            .overlay {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    @php
        $adminNama = $admin->nama ?? session('admin_nama', 'Administrator');

        $fotoAdminTersedia = $admin
            && !empty($admin->foto_profile)
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($admin->foto_profile);
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <a href="{{ route('admin.beranda') }}" class="brand">
            Ruang Karya
            <small>Platform Publikasi Cerita</small>
        </a>

        <div class="nav-title">MENU</div>

        <nav class="nav-menu">

            <a href="{{ route('admin.beranda') }}" class="nav-link">
                <i class="fa-solid fa-house"></i>
                Beranda
            </a>

            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.pengguna') }}" class="nav-link">
                <i class="fa-solid fa-users"></i>
                Data Pengguna
            </a>

            <a href="{{ route('admin.cerita') }}" class="nav-link">
                <i class="fa-solid fa-book-open"></i>
                Data Cerita
            </a>

            <a href="{{ route('admin.kategori') }}" class="nav-link">
                <i class="fa-solid fa-layer-group"></i>
                Kategori
            </a>

            <a href="{{ route('admin.analitik') }}" class="nav-link active">
                <i class="fa-solid fa-chart-pie"></i>
                Analitik
            </a>

            <a href="{{ route('admin.laporan') }}" class="nav-link">
                <i class="fa-solid fa-file-lines"></i>
                Laporan
            </a>

        </nav>

        <div class="sidebar-bottom">

            <a href="{{ route('admin.profil-admin') }}" class="admin-profile">

                <div class="admin-avatar">
                    @if ($fotoAdminTersedia)
                        <img src="{{ asset('storage/' . $admin->foto_profile) }}" alt="Foto Profil Admin">
                    @else
                        {{ strtoupper(substr($adminNama, 0, 1)) }}
                    @endif
                </div>

                <div class="admin-info">
                    <h4>{{ $adminNama }}</h4>
                    <p>Administrator</p>
                </div>

            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar
                </button>
            </form>

        </div>
    </aside>

    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- MOBILE HEADER -->
        <div class="mobile-header">

            <button type="button" class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="mobile-brand">Ruang Karya.</div>

            <div class="topbar-avatar">
                @if ($fotoAdminTersedia)
                    <img src="{{ asset('storage/' . $admin->foto_profile) }}" alt="Foto Profil Admin">
                @else
                    {{ strtoupper(substr($adminNama, 0, 1)) }}
                @endif
            </div>

        </div>

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-right">

                <span>{{ $adminNama }}</span>

                <div class="topbar-avatar">
                    @if ($fotoAdminTersedia)
                        <img src="{{ asset('storage/' . $admin->foto_profile) }}" alt="Foto Profil Admin">
                    @else
                        {{ strtoupper(substr($adminNama, 0, 1)) }}
                    @endif
                </div>

            </div>
        </div>

        <!-- HEADING -->
        <div class="page-heading">
            <h1>Analitik</h1>
            <p>Pantau perkembangan dan aktivitas platform Ruang Karya.</p>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">
            <h2>Analisis Ruang Karya</h2>
            <p>
                Lihat perkembangan jumlah pengguna, publikasi cerita,
                interaksi, serta genre yang paling diminati melalui
                ringkasan dan grafik analitik.
            </p>
        </section>

        <!-- RINGKASAN PLATFORM -->
        <div class="section-heading">
            <h3>Ringkasan Platform</h3>
            <span>Data keseluruhan</span>
        </div>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon icon-maroon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="stat-info">
                    <p>Total Pengguna</p>
                    <h2>{{ number_format($totalPengguna ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <div class="stat-info">
                    <p>Total Cerita</p>
                    <h2>{{ number_format($totalCerita ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="stat-info">
                    <p>Total Like</p>
                    <h2>{{ number_format($totalLike ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-purple">
                    <i class="fa-solid fa-bookmark"></i>
                </div>

                <div class="stat-info">
                    <p>Total Simpan</p>
                    <h2>{{ number_format($totalSimpan ?? 0) }}</h2>
                </div>
            </div>

        </section>

        <!-- STATISTIK PENGGUNA -->
        <div class="section-heading">
            <h3>Statistik Pengguna</h3>
            <span>Data perkembangan pengguna</span>
        </div>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon icon-maroon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="stat-info">
                    <p>Total Pengguna Terdaftar</p>
                    <h2>{{ number_format($totalPengguna ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-user-plus"></i>
                </div>

                <div class="stat-info">
                    <p>Pengguna Baru Bulan Ini</p>
                    <h2>{{ number_format($penggunaBaruBulanIni ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="fa-solid fa-user-check"></i>
                </div>

                <div class="stat-info">
                    <p>Sudah Mengunggah Karya</p>
                    <h2>{{ number_format($totalPenggunaAktif ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-purple">
                    <i class="fa-solid fa-user-clock"></i>
                </div>

                <div class="stat-info">
                    <p>Belum Mengunggah Karya</p>
                    <h2>{{ number_format($totalPenggunaBelumAktif ?? 0) }}</h2>
                </div>
            </div>

        </section>

        <!-- GRAFIK PERTUMBUHAN PENGGUNA -->
        <div class="section-heading">
            <h3>Pertumbuhan Pengguna</h3>
            <span>Enam bulan terakhir</span>
        </div>

        <section class="panel" style="margin-bottom: 25px;">

            <div class="panel-header">
                <div>
                    <h3>Grafik Pendaftaran Pengguna</h3>
                    <p>Jumlah pengguna baru yang mendaftar setiap bulan.</p>
                </div>

                <i class="fa-solid fa-chart-line"></i>
            </div>

            <div class="chart-container">
                <canvas id="grafikPengguna"></canvas>
            </div>

        </section>

        <!-- GRAFIK PUBLIKASI -->
        <div class="section-heading">
            <h3>Statistik Publikasi</h3>
            <span>Perkembangan cerita</span>
        </div>

        <section class="chart-grid">

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Aktivitas Unggahan Cerita</h3>
                        <p>Jumlah cerita yang diunggah dalam 6 bulan terakhir.</p>
                    </div>

                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div class="chart-container">
                    <canvas id="grafikUnggahan"></canvas>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Perbandingan Kategori</h3>
                        <p>Jumlah cerpen dan puisi yang diterbitkan.</p>
                    </div>

                    <i class="fa-solid fa-chart-pie"></i>
                </div>

                <div class="chart-container small">
                    <canvas id="grafikKategori"></canvas>
                </div>
            </div>

        </section>

        <!-- ANALISIS GENRE -->
        <div class="section-heading">
            <h3>Analisis Genre</h3>
            <span>Genre berdasarkan jumlah karya</span>
        </div>

        <section class="chart-grid-bottom">

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Genre Terpopuler</h3>
                        <p>Lima genre dengan jumlah karya terbanyak.</p>
                    </div>

                    <i class="fa-solid fa-ranking-star"></i>
                </div>

                <div class="chart-container">
                    <canvas id="grafikGenre"></canvas>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Rincian Genre</h3>
                        <p>Jumlah karya pada setiap genre teratas.</p>
                    </div>

                    <i class="fa-solid fa-list"></i>
                </div>

                <div class="genre-list">

                    @forelse($genreTerpopuler as $genre)

                        <div class="genre-item">
                            <span class="genre-name">
                                {{ $genre->nama_genre }}
                            </span>

                            <span class="genre-total">
                                {{ number_format($genre->total_karya) }} karya
                            </span>
                        </div>

                    @empty

                        <div class="empty-state">
                            <i class="fa-solid fa-layer-group"></i>
                            Belum ada data genre.
                        </div>

                    @endforelse

                </div>
            </div>

        </section>

        <!-- CERITA TERPOPULER -->
        <div class="section-heading">
            <h3>Cerita Terpopuler</h3>
            <span>Berdasarkan jumlah like</span>
        </div>

        <section class="panel">

            <div class="panel-header">
                <div>
                    <h3>Top 5 Cerita</h3>
                    <p>Cerita yang paling banyak mendapatkan apresiasi pengguna.</p>
                </div>

                <i class="fa-solid fa-fire"></i>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>JUDUL CERITA</th>
                            <th>PENULIS</th>
                            <th>JUMLAH LIKE</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($ceritaTerpopuler as $index => $cerita)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="story-title">
                                        {{ $cerita->judul }}
                                    </div>
                                </td>

                                <td>
                                    {{ $cerita->nama_pencipta ?: ($cerita->nama ?? 'Pengguna') }}
                                </td>

                                <td>
                                    <span class="like-count">
                                        <i class="fa-solid fa-heart"></i>
                                        {{ number_format($cerita->total_like) }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fa-regular fa-folder-open"></i>
                                        Belum ada cerita.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} Ruang Karya. All rights reserved.
        </div>

    </main>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-bottom">

        <a href="{{ route('admin.beranda') }}">
            <i class="fa-solid fa-house"></i>
            <span>Beranda</span>
        </a>

        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.pengguna') }}">
            <i class="fa-solid fa-users"></i>
            <span>Pengguna</span>
        </a>

        <a href="{{ route('admin.cerita') }}">
            <i class="fa-solid fa-book-open"></i>
            <span>Data Cerita</span>
        </a>

        <a href="{{ route('admin.analitik') }}" class="active">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Analitik</span>
        </a>

    </nav>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('overlay').classList.toggle('show');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('overlay').classList.remove('show');
        }

        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // DATA DARI LARAVEL
        const labelBulan = @json($labelBulan ?? []);
        const dataUnggahan = @json($dataUnggahan ?? []);

        const labelKategori = @json($labelKategori ?? []);
        const dataKategori = @json($dataKategori ?? []);

        const labelGenre = @json($labelGenre ?? []);
        const dataGenre = @json($dataGenre ?? []);

        const labelBulanPengguna = @json($labelBulanPengguna ?? []);
        const dataPenggunaBaru = @json($dataPenggunaBaru ?? []);

        // PENGATURAN UMUM
        Chart.defaults.font.family = 'DM Sans';
        Chart.defaults.color = '#958992';

        // GRAFIK PERTUMBUHAN PENGGUNA
        new Chart(document.getElementById('grafikPengguna'), {
            type: 'line',
            data: {
                labels: labelBulanPengguna,
                datasets: [{
                    label: 'Pengguna Baru',
                    data: dataPenggunaBaru,
                    borderColor: '#26845b',
                    backgroundColor: 'rgba(38, 132, 91, 0.10)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 5,
                    pointBackgroundColor: '#26845b',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#f3edf0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // GRAFIK UNGGAHAN
        new Chart(document.getElementById('grafikUnggahan'), {
            type: 'line',
            data: {
                labels: labelBulan,
                datasets: [{
                    label: 'Jumlah Cerita',
                    data: dataUnggahan,
                    borderColor: '#8e1c1c',
                    backgroundColor: 'rgba(142, 28, 28, 0.10)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#8e1c1c',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#f3edf0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // GRAFIK KATEGORI
        new Chart(document.getElementById('grafikKategori'), {
            type: 'doughnut',
            data: {
                labels: labelKategori,
                datasets: [{
                    data: dataKategori,
                    backgroundColor: [
                        '#8e1c1c',
                        '#d28a38'
                    ],
                    borderWidth: 0,
                    hoverOffset: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                }
            }
        });

        // GRAFIK GENRE
        new Chart(document.getElementById('grafikGenre'), {
            type: 'bar',
            data: {
                labels: labelGenre,
                datasets: [{
                    label: 'Jumlah Karya',
                    data: dataGenre,
                    backgroundColor: '#8e1c1c',
                    borderRadius: 7,
                    maxBarThickness: 35
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#f3edf0'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
