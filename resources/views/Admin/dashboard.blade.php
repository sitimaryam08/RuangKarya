
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @php
        $admin = \Illuminate\Support\Facades\DB::table('admin')
            ->where('id_admin', session('admin_id'))
            ->first();

        $namaAdmin = $admin->nama ?? session('admin_nama', 'Administrator');
        $fotoAdmin = $admin->foto_profile ?? null;
        $inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
    @endphp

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
            min-width: 0;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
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
            border-radius: 50%;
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
            max-width: 145px;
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
            border-radius: 50%;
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
        }

        .welcome-card p {
            font-size: 12px;
            opacity: .85;
            line-height: 1.7;
            max-width: 550px;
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

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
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

        .icon-maroon {
            background: #fff0f0;
            color: var(--maroon);
        }

        .icon-blue {
            background: #edf4ff;
            color: var(--blue);
        }

        .icon-orange {
            background: #fff5e9;
            color: var(--orange);
        }

        .icon-purple {
            background: #f3eef9;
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
            font-size: 23px;
            font-weight: 800;
        }

        /* CONTENT */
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

        /* ACTIVITY LIST */
        .user-list {
            display: flex;
            flex-direction: column;
        }

        .user-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 0;
            border-bottom: 1px solid #f4eff1;
        }

        .user-item:last-child {
            border-bottom: none;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--pink);
            color: var(--maroon);
            flex-shrink: 0;
        }

        .user-detail {
            flex: 1;
            min-width: 0;
        }

        .user-detail h4 {
            font-size: 11px;
            font-weight: 700;
        }

        .user-detail p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .user-count {
            color: var(--maroon);
            background: var(--pink);
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 400px;
        }

        th {
            text-align: left;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            padding: 11px 9px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 13px 9px;
            border-bottom: 1px solid #f4eff1;
            font-size: 11px;
            color: #655861;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .work-title {
            color: var(--text);
            font-weight: 700;
            max-width: 180px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            background: #eaf7ef;
            color: var(--green);
        }

        .status.draft {
            background: #fff5e9;
            color: var(--orange);
        }

        .status.other {
            background: #f1eef5;
            color: var(--purple);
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

        /* CERITA TERPOPULER */
        .popular-panel {
            margin-bottom: 30px;
        }

        .popular-rank {
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f3f5;
            color: #766a72;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
        }

        .popular-rank.first {
            background: var(--pink);
            color: var(--maroon);
        }

        .popular-like {
            color: var(--maroon);
            background: var(--pink);
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .popular-like i {
            margin-right: 4px;
        }

        /* RANKING PENGGUNA */
        .ranking-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .ranking-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 20px;
            min-width: 0;
        }

        .ranking-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .ranking-icon {
            width: 37px;
            height: 37px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ranking-icon.karya {
            background: #fff0f0;
            color: var(--maroon);
        }

        .ranking-icon.like {
            background: #fff5e9;
            color: var(--orange);
        }

        .ranking-icon.pengikut {
            background: #edf4ff;
            color: var(--blue);
        }

        .ranking-header h3 {
            font-size: 13px;
            font-weight: 700;
        }

        .ranking-header p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .ranking-list {
            display: flex;
            flex-direction: column;
        }

        .ranking-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px 0;
            border-bottom: 1px solid #f4eff1;
            min-width: 0;
        }

        .ranking-item:last-child {
            border-bottom: none;
        }

        .ranking-number {
            width: 21px;
            height: 21px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f3f5;
            color: #766a72;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .ranking-number.first {
            background: var(--pink);
            color: var(--maroon);
        }

        .ranking-profile {
            display: flex;
            align-items: center;
            gap: 9px;
            flex: 1;
            min-width: 0;
            color: inherit;
        }

        .ranking-profile:hover .ranking-name {
            color: var(--maroon);
        }

        .ranking-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .ranking-detail {
            min-width: 0;
        }

        .ranking-name {
            font-size: 11px;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: .2s;
        }

        .ranking-username {
            color: var(--muted);
            font-size: 9px;
            margin-top: 3px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .ranking-total {
            color: var(--maroon);
            background: var(--pink);
            padding: 6px 8px;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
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

            .ranking-grid {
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

            .ranking-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .panel,
            .ranking-panel {
                padding: 16px;
            }

            .panel-header {
                margin-bottom: 13px;
            }

            .panel-header h3 {
                font-size: 13px;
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

            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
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

        <div class="sidebar-bottom">
            <a href="{{ route('admin.profil-admin') }}" class="admin-profile">

                <div class="admin-avatar">
                    @if ($fotoAdmin)
                        <img
                            src="{{ asset('storage/' . $fotoAdmin) }}"
                            alt="Foto Profil Admin"
                            onerror="this.style.display='none'; this.parentElement.textContent='{{ $inisialAdmin }}';"
                        >
                    @else
                        {{ $inisialAdmin }}
                    @endif
                </div>

                <div class="admin-info">
                    <h4>{{ $namaAdmin }}</h4>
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
            <button class="menu-toggle" type="button" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="mobile-brand">Ruang Karya.</div>

            <div class="topbar-avatar">
                @if ($fotoAdmin)
                    <img
                        src="{{ asset('storage/' . $fotoAdmin) }}"
                        alt="Foto Profil Admin"
                        onerror="this.style.display='none'; this.parentElement.textContent='{{ $inisialAdmin }}';"
                    >
                @else
                    {{ $inisialAdmin }}
                @endif
            </div>
        </div>

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-right">
                <span>{{ $namaAdmin }}</span>

                <div class="topbar-avatar">
                    @if ($fotoAdmin)
                        <img
                            src="{{ asset('storage/' . $fotoAdmin) }}"
                            alt="Foto Profil Admin"
                            onerror="this.style.display='none'; this.parentElement.textContent='{{ $inisialAdmin }}';"
                        >
                    @else
                        {{ $inisialAdmin }}
                    @endif
                </div>
            </div>
        </div>

        <!-- HEADING -->
        <div class="page-heading">
            <h1>Dashboard</h1>
            <p>Pantau aktivitas dan perkembangan platform Ruang Karya.</p>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">
            <h2>Selamat Datang, {{ $namaAdmin }}!</h2>
            <p>
                Berikut adalah ringkasan aktivitas Ruang Karya.
                Pantau jumlah pengguna, karya yang diterbitkan, serta
                perkembangan genre Cerpen dan Puisi melalui dashboard ini.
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
                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="stat-info">
                    <p>Total Cerita</p>
                    <h2>{{ number_format($totalKarya ?? 0) }}</h2>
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

        <!-- CERITA TERBARU DAN AKTIVITAS -->
        <section class="content-grid">

            <div class="panel">
                <div class="panel-header">
                    <h3>Cerita Terbaru</h3>
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>JUDUL CERITA</th>
                                <th>PENCIPTA</th>
                                <th>TANGGAL</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($karyaTerbaru ?? [] as $karya)
                                <tr>
                                    <td>
                                        <div class="work-title">
                                            {{ $karya->judul }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $karya->nama_pencipta ?: ($karya->nama ?? 'Pengguna') }}
                                    </td>

                                    <td>
                                        {{ $karya->tanggal_upload
                                            ? \Carbon\Carbon::parse($karya->tanggal_upload)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @php
                                            $status = strtolower($karya->status ?? '');
                                        @endphp

                                        <span class="status {{ $status === 'draft' ? 'draft' : (!in_array($status, ['terbit', 'diterbitkan', 'published', 'publish']) ? 'other' : '') }}">
                                            {{ $karya->status ?: 'Tidak diketahui' }}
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
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3>Aktivitas Platform</h3>
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div class="user-list">

                    <div class="user-item">
                        <div class="user-avatar">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <div class="user-detail">
                            <h4>Total karya diterbitkan</h4>
                            <p>Seluruh karya pengguna</p>
                        </div>

                        <div class="user-count">
                            {{ number_format($totalKarya ?? 0) }} karya
                        </div>
                    </div>

                    <div class="user-item">
                        <div class="user-avatar">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div class="user-detail">
                            <h4>Total pengguna</h4>
                            <p>Pengguna terdaftar</p>
                        </div>

                        <div class="user-count">
                            {{ number_format($totalPengguna ?? 0) }} orang
                        </div>
                    </div>

                    <div class="user-item">
                        <div class="user-avatar">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>

                        <div class="user-detail">
                            <h4>Total genre</h4>
                            <p>Genre Cerpen dan Puisi</p>
                        </div>

                        <div class="user-count">
                            {{ number_format(($totalGenreCerpen ?? 0) + ($totalGenrePuisi ?? 0)) }} genre
                        </div>
                    </div>

                </div>
            </div>

        </section>

        <!-- CERITA TERPOPULER -->
        <div class="section-heading">
            <h3>Cerita Terpopuler</h3>
            <span>5 cerita dengan like terbanyak</span>
        </div>

        <section class="panel popular-panel">

            <div class="panel-header">
                <h3>Daftar Cerita Terpopuler</h3>
                <i class="fa-solid fa-fire"></i>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>PERINGKAT</th>
                            <th>JUDUL CERITA</th>
                            <th>PENCIPTA</th>
                            <th>TANGGAL UPLOAD</th>
                            <th>JUMLAH LIKE</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ceritaTerpopuler ?? [] as $index => $cerita)
                            <tr>
                                <td>
                                    <div class="popular-rank {{ $index === 0 ? 'first' : '' }}">
                                        {{ $index + 1 }}
                                    </div>
                                </td>

                                <td>
                                    <div class="work-title">
                                        {{ $cerita->judul }}
                                    </div>
                                </td>

                                <td>
                                    {{ $cerita->nama_pencipta ?: ($cerita->nama_pengguna ?? 'Pengguna') }}
                                </td>

                                <td>
                                    {{ $cerita->tanggal_upload
                                        ? \Carbon\Carbon::parse($cerita->tanggal_upload)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="popular-like">
                                        <i class="fa-solid fa-heart"></i>
                                        {{ number_format($cerita->total_like ?? 0) }} like
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-fire"></i>
                                        Belum ada cerita terpopuler.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <!-- PERINGKAT PENGGUNA -->
        <div class="section-heading">
            <h3>Peringkat Pengguna</h3>
            <span>5 pengguna teratas</span>
        </div>

        <section class="ranking-grid">

            <!-- KARYA TERBANYAK -->
            <div class="ranking-panel">
                <div class="ranking-header">
                    <div class="ranking-icon karya">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div>
                        <h3>Karya Terbanyak</h3>
                        <p>Pengguna paling produktif</p>
                    </div>
                </div>

                <div class="ranking-list">
                    @forelse($penggunaKaryaTerbanyak ?? [] as $index => $pengguna)
                        <div class="ranking-item">

                            <div class="ranking-number {{ $index === 0 ? 'first' : '' }}">
                                {{ $index + 1 }}
                            </div>

                            <a href="{{ route('profil.user', ['id_pengguna' => $pengguna->id_pengguna]) }}"
                               class="ranking-profile">

                                @if(!empty($pengguna->foto_profile))
                                    <img
                                        src="{{ asset('storage/' . $pengguna->foto_profile) }}"
                                        alt="Foto profil"
                                        class="ranking-avatar"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="ranking-avatar" style="display:none;">
                                        {{ strtoupper(substr($pengguna->nama ?: $pengguna->username, 0, 1)) }}
                                    </div>
                                @else
                                    <div class="ranking-avatar">
                                        {{ strtoupper(substr($pengguna->nama ?: $pengguna->username, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="ranking-detail">
                                    <div class="ranking-name">
                                        {{ $pengguna->nama ?: $pengguna->username }}
                                    </div>

                                    <div class="ranking-username">
                                        {{ '@' . $pengguna->username }}
                                    </div>
                                </div>
                            </a>

                            <div class="ranking-total">
                                {{ number_format($pengguna->total_karya ?? 0) }} karya
                            </div>

                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fa-solid fa-book-open"></i>
                            Belum ada data karya.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- LIKE TERBANYAK -->
            <div class="ranking-panel">
                <div class="ranking-header">
                    <div class="ranking-icon like">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <div>
                        <h3>Like Terbanyak</h3>
                        <p>Pengguna dengan karya paling disukai</p>
                    </div>
                </div>

                <div class="ranking-list">
                    @forelse($penggunaLikeTerbanyak ?? [] as $index => $pengguna)
                        <div class="ranking-item">

                            <div class="ranking-number {{ $index === 0 ? 'first' : '' }}">
                                {{ $index + 1 }}
                            </div>

                            <a href="{{ route('profil.user', ['id_pengguna' => $pengguna->id_pengguna]) }}"
                               class="ranking-profile">

                                @if(!empty($pengguna->foto_profile))
                                    <img
                                        src="{{ asset('storage/' . $pengguna->foto_profile) }}"
                                        alt="Foto profil"
                                        class="ranking-avatar"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="ranking-avatar" style="display:none;">
                                        {{ strtoupper(substr($pengguna->nama ?: $pengguna->username, 0, 1)) }}
                                    </div>
                                @else
                                    <div class="ranking-avatar">
                                        {{ strtoupper(substr($pengguna->nama ?: $pengguna->username, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="ranking-detail">
                                    <div class="ranking-name">
                                        {{ $pengguna->nama ?: $pengguna->username }}
                                    </div>

                                    <div class="ranking-username">
                                        {{ '@' . $pengguna->username }}
                                    </div>
                                </div>
                            </a>

                            <div class="ranking-total">
                                {{ number_format($pengguna->total_like ?? 0) }} like
                            </div>

                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fa-solid fa-heart"></i>
                            Belum ada data like.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- PENGIKUT TERBANYAK -->
            <div class="ranking-panel">
                <div class="ranking-header">
                    <div class="ranking-icon pengikut">
                        <i class="fa-solid fa-user-group"></i>
                    </div>

                    <div>
                        <h3>Pengikut Terbanyak</h3>
                        <p>Pengguna dengan followers terbanyak</p>
                    </div>
                </div>

                <div class="ranking-list">
                    @forelse($penggunaPengikutTerbanyak ?? [] as $index => $pengguna)
                        <div class="ranking-item">

                            <div class="ranking-number {{ $index === 0 ? 'first' : '' }}">
                                {{ $index + 1 }}
                            </div>

                            <a href="{{ route('profil.user', ['id_pengguna' => $pengguna->id_pengguna]) }}"
                               class="ranking-profile">

                                @if(!empty($pengguna->foto_profile))
                                    <img
                                        src="{{ asset('storage/' . $pengguna->foto_profile) }}"
                                        alt="Foto profil"
                                        class="ranking-avatar"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="ranking-avatar" style="display:none;">
                                        {{ strtoupper(substr($pengguna->nama ?: $pengguna->username, 0, 1)) }}
                                    </div>
                                @else
                                    <div class="ranking-avatar">
                                        {{ strtoupper(substr($pengguna->nama ?: $pengguna->username, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="ranking-detail">
                                    <div class="ranking-name">
                                        {{ $pengguna->nama ?: $pengguna->username }}
                                    </div>

                                    <div class="ranking-username">
                                        {{ '@' . $pengguna->username }}
                                    </div>
                                </div>
                            </a>

                            <div class="ranking-total">
                                {{ number_format($pengguna->total_pengikut ?? 0) }} pengikut
                            </div>

                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fa-solid fa-user-group"></i>
                            Belum ada data pengikut.
                        </div>
                    @endforelse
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

        <a href="{{ route('admin.beranda') }}">
            <i class="fa-solid fa-house"></i>
            <span>Beranda</span>
        </a>

        <a href="{{ route('admin.dashboard') }}" class="active">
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
