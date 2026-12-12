
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin | Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
            --blue: #4778b8;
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

        button {
            font-family: inherit;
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

        /* PROFIL ADMIN */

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

        .admin-avatar,
        .topbar-avatar {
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

        .admin-avatar img,
        .topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .admin-info {
            min-width: 0;
        }

        .admin-info h4 {
            font-size: 12px;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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

        /* MAIN CONTENT */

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
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: var(--text);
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
            content: '\f02d';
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
            position: relative;
            z-index: 1;
        }

        .welcome-card p {
            font-size: 12px;
            opacity: .85;
            line-height: 1.7;
            max-width: 550px;
            position: relative;
            z-index: 1;
        }

        /* SECTION HEADING */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .section-heading h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .section-heading span {
            font-size: 11px;
            color: var(--muted);
        }

        /* STATISTIK */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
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

        .icon-maroon { background: #fff0f0; color: var(--maroon); }
        .icon-blue { background: #edf4ff; color: var(--blue); }
        .icon-green { background: #eaf7ef; color: var(--green); }
        .icon-orange { background: #fff5e9; color: var(--orange); }
        .icon-purple { background: #f3eef9; color: var(--purple); }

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
            font-size: 23px;
            font-weight: 800;
        }

        /* CONTENT GRID */

        .content-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 20px;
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
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 14px;
            font-weight: 700;
        }

        .panel-header i {
            color: var(--maroon);
            font-size: 14px;
        }

        .panel-desc {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            margin-top: -10px;
            margin-bottom: 17px;
        }

        /* MANAGEMENT LIST */

        .management-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .management-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 11px;
            transition: .2s;
        }

        .management-item:hover {
            border-color: #d8b5b5;
            background: #fffafa;
        }

        .management-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .management-info {
            flex: 1;
            min-width: 0;
        }

        .management-info h4 {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .management-info p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .management-item > i {
            color: #b8a9af;
            font-size: 12px;
        }

        /* TENTANG RUANG KARYA */

        .info-box {
            background: #fff8f8;
            border: 1px solid #f2e2e2;
            padding: 16px;
            border-radius: 12px;
            margin-top: 16px;
        }

        .info-box i {
            color: var(--maroon);
            font-size: 18px;
            margin-bottom: 10px;
        }

        .info-box h4 {
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-box p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .quote {
            margin-top: 15px;
            padding: 15px;
            border-left: 3px solid var(--maroon);
            background: #faf7f8;
            border-radius: 0 9px 9px 0;
            font-family: 'Playfair Display', serif;
            font-size: 13px;
            line-height: 1.7;
            color: #6c5159;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            padding: 20px 0 10px;
        }

        .overlay,
        .mobile-bottom {
            display: none;
        }

        /* TABLET */

        @media (max-width: 1150px) {
            .main {
                padding: 27px 25px 45px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE */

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

            .section-heading {
                margin-bottom: 13px;
            }

            .section-heading h3 {
                font-size: 14px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 11px;
                margin-bottom: 25px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-icon {
                width: 43px;
                height: 43px;
                font-size: 16px;
            }

            .stat-info h2 {
                font-size: 21px;
            }

            .content-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .panel {
                padding: 16px;
            }

            .panel-header {
                margin-bottom: 13px;
            }

            .panel-header h3 {
                font-size: 13px;
            }

            .management-item {
                padding: 11px;
            }

            .footer {
                padding-bottom: 20px;
            }

            .mobile-bottom {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                min-height: 66px;
                background: white;
                border-top: 1px solid var(--border);
                justify-content: space-around;
                align-items: center;
                z-index: 900;
                padding: 5px 3px;
                padding-bottom: max(5px, env(safe-area-inset-bottom));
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

        @media (max-width: 380px) {
            .main {
                padding-left: 13px;
                padding-right: 13px;
            }

            .welcome-card h2 {
                font-size: 19px;
            }

            .stat-card {
                gap: 11px;
            }

            .mobile-bottom a {
                font-size: 8px;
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
        $fotoAdmin = $admin->foto_profile ?? null;

        $fotoAdminTersedia = !empty($fotoAdmin)
            && $fotoAdmin !== 'default.png'
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoAdmin);
    @endphp

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <a href="{{ route('admin.beranda') }}" class="brand">
            Ruang Karya
            <small>Platform Publikasi Cerita</small>
        </a>

        <div class="nav-title">MENU</div>

        <nav class="nav-menu">

            <a href="{{ route('admin.beranda') }}" class="nav-link active">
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

            <a href="{{ route('admin.analitik') }}" class="nav-link">
                <i class="fa-solid fa-chart-pie"></i>
                Analitik
            </a>

            <a href="{{ route('admin.laporan') }}" class="nav-link">
                <i class="fa-solid fa-file-lines"></i>
                Laporan
            </a>

        </nav>

        <!-- PROFIL ADMIN -->

        <div class="sidebar-bottom">

            <a href="{{ route('admin.profil-admin') }}" class="admin-profile">

                <div class="admin-avatar">
                    @if ($fotoAdminTersedia)
                        <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto profil admin">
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

    <!-- OVERLAY MOBILE -->

    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- HEADER MOBILE -->

        <div class="mobile-header">

            <button class="menu-toggle" type="button"
                onclick="toggleSidebar()" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="mobile-brand">Ruang Karya.</div>

            <div class="topbar-avatar">
                @if ($fotoAdminTersedia)
                    <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto profil admin">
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
                        <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto profil admin">
                    @else
                        {{ strtoupper(substr($adminNama, 0, 1)) }}
                    @endif
                </div>

            </div>
        </div>

        <!-- PAGE HEADING -->

        <div class="page-heading">
            <h1>Beranda Admin</h1>
            <p>Selamat datang kembali di panel pengelolaan Ruang Karya.</p>
        </div>

        <!-- WELCOME -->

        <section class="welcome-card">
            <h2>Selamat Datang, {{ $adminNama }}!</h2>

            <p>
                Kelola Ruang Karya dengan mudah. Pantau aktivitas pengguna,
                karya yang diterbitkan, dan perkembangan galeri digital
                melalui halaman administrator ini.
            </p>
        </section>

        <!-- RINGKASAN PLATFORM -->

        <div class="section-heading">
            <h3>Ringkasan Ruang Karya</h3>
            <span>Informasi umum platform saat ini</span>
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
                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="stat-info">
                    <p>Total Karya</p>
                    <h2>{{ number_format($totalKarya ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div class="stat-info">
                    <p>Total Kategori</p>
                    <h2>{{ number_format($totalKategori ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div class="stat-info">
                    <p>Total Genre Cerpen</p>
                    <h2>{{ number_format($totalGenreCerpen ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-purple">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>
                <div class="stat-info">
                    <p>Total Genre Puisi</p>
                    <h2>{{ number_format($totalGenrePuisi ?? 0) }}</h2>
                </div>
            </div>

        </section>

        <!-- KONTEN UTAMA -->

        <section class="content-grid">

            <!-- PENGELOLAAN PLATFORM -->

            <div class="panel">

                <div class="panel-header">
                    <h3>Pengelolaan Platform</h3>
                    <i class="fa-solid fa-sliders"></i>
                </div>

                <p class="panel-desc">
                    Pilih bagian yang ingin kamu kelola melalui menu berikut.
                </p>

                <div class="management-list">

                    <a href="{{ route('admin.dashboard') }}" class="management-item">
                        <div class="management-icon">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <div class="management-info">
                            <h4>Dashboard</h4>
                            <p>Lihat ringkasan dan aktivitas platform.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                    <a href="{{ route('admin.pengguna') }}" class="management-item">
                        <div class="management-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="management-info">
                            <h4>Data Pengguna</h4>
                            <p>Kelola informasi pengguna Ruang Karya.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                    <a href="{{ route('admin.cerita') }}" class="management-item">
                        <div class="management-icon">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <div class="management-info">
                            <h4>Data Karya</h4>
                            <p>Pantau karya yang diterbitkan pengguna.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                    <a href="{{ route('admin.kategori') }}" class="management-item">
                        <div class="management-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div class="management-info">
                            <h4>Kategori</h4>
                            <p>Kelola jenis karya dan genre.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                    <a href="{{ route('admin.laporan') }}" class="management-item">
                        <div class="management-icon">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <div class="management-info">
                            <h4>Laporan</h4>
                            <p>Lihat laporan dan perkembangan platform.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>
            </div>

            <!-- TENTANG RUANG KARYA -->

            <div class="panel">

                <div class="panel-header">
                    <h3>Tentang Ruang Karya</h3>
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>

                <p class="panel-desc">
                    Ruang Karya merupakan ruang digital untuk berbagi cerita.
                </p>

                <div class="info-box">
                    <i class="fa-solid fa-feather-pointed"></i>

                    <h4>Ruang untuk Berkarya</h4>

                    <p>
                        Setiap pengguna memiliki kesempatan untuk menuangkan
                        ide, kreativitas, dan imajinasinya melalui karya
                        yang diterbitkan.
                    </p>
                </div>

                <div class="quote">
                    "Setiap karya memiliki cerita, dan setiap cerita
                    layak untuk dibagikan."
                </div>

            </div>

        </section>

        <!-- FOOTER -->

        <div class="footer">
            © {{ date('Y') }} Ruang Karya. All rights reserved.
        </div>

    </main>

    <!-- MOBILE BOTTOM NAVIGATION -->

    <nav class="mobile-bottom">

        <a href="{{ route('admin.beranda') }}" class="active">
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

        <a href="{{ route('admin.laporan') }}">
            <i class="fa-solid fa-file-lines"></i>
            <span>Laporan</span>
        </a>

    </nav>

    <!-- JAVASCRIPT -->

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
    </script>

</body>
</html>
