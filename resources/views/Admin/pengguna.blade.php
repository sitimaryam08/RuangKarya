
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna | Ruang Karya</title>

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
        }

        .admin-avatar,
        .topbar-avatar {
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

        /* FOTO PROFIL ADMIN */
        .admin-avatar img,
        .topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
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
            content: '\f0c0';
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
        }

        .section-heading h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .section-heading span {
            font-size: 11px;
            color: var(--muted);
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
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

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(80, 30, 40, .05);
        }

        .summary-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #fff0f0;
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .summary-info p {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 5px;
        }

        .summary-info h2 {
            font-size: 23px;
            font-weight: 800;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            margin-bottom: 25px;
            min-width: 0;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 10px;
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
            margin-top: 5px;
        }

        /* SEARCH */
        .search-box {
            position: relative;
            width: 260px;
            flex-shrink: 0;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #a99c9c;
            font-size: 13px;
        }

        .search-box input {
            width: 100%;
            border: 1px solid var(--border);
            outline: none;
            padding: 11px 13px 11px 37px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
        }

        .search-box input:focus {
            border-color: var(--maroon);
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1250px;
        }

        thead {
            background: #fff8f8;
        }

        th {
            padding: 13px 14px;
            text-align: left;
            font-size: 10px;
            color: #8b7777;
            letter-spacing: .5px;
            font-weight: 800;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #f4eeee;
            font-size: 12px;
            color: #655959;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fffafa;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .user-profile-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: inherit;
        }

        .user-profile-link:hover .user-name {
            color: var(--maroon);
        }

        .user-avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--pink);
            flex-shrink: 0;
        }

        .user-avatar-fallback {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .user-name {
            color: var(--text);
            font-weight: 700;
            font-size: 12px;
        }

        .user-username {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .email-text {
            color: #655959;
            font-size: 11px;
        }

        .password-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #f5f1ed;
            color: #79634d;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .date-text {
            color: #655959;
            font-size: 11px;
        }

        .follow-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff0f0;
            color: var(--maroon);
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .follow-badge.following {
            background: #f5f1ed;
            color: #79634d;
        }

        .number-badge {
            background: #f7f4f4;
            color: #655959;
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 11px;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-state i {
            display: block;
            font-size: 27px;
            margin-bottom: 10px;
            color: #c9b6b6;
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

        /* TABLET */
        @media (max-width: 1150px) {
            .main {
                padding: 27px 25px 45px;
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

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 11px;
                margin-bottom: 22px;
            }

            .summary-card {
                padding: 15px;
            }

            .summary-icon {
                width: 43px;
                height: 43px;
                font-size: 16px;
            }

            .summary-info h2 {
                font-size: 21px;
            }

            .panel {
                padding: 16px;
            }

            .panel-header {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 13px;
            }

            .panel-header h3 {
                font-size: 13px;
            }

            .search-box {
                width: 100%;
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

            .summary-card {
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
        $namaAdmin = $admin->nama ?? session('admin_nama', 'Administrator');
        $fotoAdmin = $admin->foto_profile ?? null;
        $inisialAdmin = strtoupper(substr(trim($namaAdmin), 0, 1));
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

            <a href="{{ route('admin.pengguna') }}" class="nav-link active">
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
            <h1>Data Pengguna</h1>
            <p>Kelola dan pantau informasi akun pengguna Ruang Karya.</p>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">
            <h2>Pengguna Ruang Karya</h2>

            <p>
                Pantau informasi akun pengguna, tanggal pendaftaran,
                jumlah karya, following, followers, like, dan komentar
                yang diterima setiap pengguna.
            </p>
        </section>

        <!-- RINGKASAN -->
        <div class="section-heading">
            <h3>Ringkasan Pengguna</h3>
            <span>Data keseluruhan</span>
        </div>

        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="summary-info">
                    <p>Total Pengguna</p>
                    <h2>{{ number_format($totalPengguna ?? 0) }}</h2>
                </div>
            </div>

        </section>

        <!-- DAFTAR PENGGUNA -->
        <section class="panel">

            <div class="panel-header">

                <div>
                    <h3>Daftar Pengguna</h3>
                    <p class="panel-desc">
                        Informasi akun dan statistik aktivitas setiap pengguna.
                    </p>
                </div>

                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Cari nama, username, atau email..."
                        onkeyup="cariPengguna()"
                    >
                </div>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>PENGGUNA</th>
                            <th>EMAIL</th>
                            <th>KATA SANDI</th>
                            <th>TANGGAL DIBUAT</th>
                            <th>JUMLAH KARYA</th>
                            <th>FOLLOWING</th>
                            <th>FOLLOWERS</th>
                            <th>TOTAL LIKE</th>
                            <th>TOTAL KOMENTAR</th>
                        </tr>
                    </thead>

                    <tbody id="tabelPengguna">

                        @forelse($daftarPengguna as $index => $pengguna)

                            <tr class="baris-pengguna">

                                <td>{{ $index + 1 }}</td>

                                <!-- PENGGUNA -->
                                <td>
                                    <div class="user-info">

                                        <a
                                            href="{{ route('profil.user', ['id_pengguna' => $pengguna->id_pengguna]) }}"
                                            class="user-profile-link"
                                            title="Lihat profil {{ $pengguna->nama }}"
                                        >

                                            @if(!empty($pengguna->foto_profile))

                                                <img
                                                    src="{{ asset('storage/' . $pengguna->foto_profile) }}"
                                                    alt="Foto {{ $pengguna->nama }}"
                                                    class="user-avatar"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                >

                                                <div class="user-avatar-fallback" style="display:none;">
                                                    {{ strtoupper(substr(trim($pengguna->nama ?? 'U'), 0, 1)) }}
                                                </div>

                                            @else

                                                <div class="user-avatar-fallback">
                                                    {{ strtoupper(substr(trim($pengguna->nama ?? 'U'), 0, 1)) }}
                                                </div>

                                            @endif

                                            <div>
                                                <div class="user-name">
                                                    {{ $pengguna->nama }}
                                                </div>

                                                <div class="user-username">
                                                    {{ '@' . $pengguna->username }}
                                                </div>
                                            </div>

                                        </a>

                                    </div>
                                </td>

                                <!-- EMAIL -->
                                <td>
                                    <span class="email-text">
                                        {{ $pengguna->email ?? '-' }}
                                    </span>
                                </td>

                                <!-- PASSWORD -->
                                <td>
                                    <span class="password-badge">
                                        <i class="fa-solid fa-lock"></i>
                                        Tersimpan aman
                                    </span>
                                </td>

                                <!-- TANGGAL DIBUAT -->
                                <td>
                                    <span class="date-text">
                                        @if(!empty($pengguna->tanggal_daftar))
                                            {{ \Carbon\Carbon::parse($pengguna->tanggal_daftar)->translatedFormat('d F Y') }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </td>

                                <!-- KARYA -->
                                <td>
                                    <span class="number-badge">
                                        {{ number_format($pengguna->total_karya ?? 0) }}
                                    </span>
                                </td>

                                <!-- FOLLOWING -->
                                <td>
                                    <span class="follow-badge following">
                                        <i class="fa-solid fa-user-plus"></i>
                                        {{ number_format($pengguna->total_following ?? 0) }}
                                    </span>
                                </td>

                                <!-- FOLLOWERS -->
                                <td>
                                    <span class="follow-badge">
                                        <i class="fa-solid fa-users"></i>
                                        {{ number_format($pengguna->total_followers ?? 0) }}
                                    </span>
                                </td>

                                <!-- LIKE -->
                                <td>
                                    <span class="follow-badge">
                                        <i class="fa-solid fa-heart"></i>
                                        {{ number_format($pengguna->total_like ?? 0) }}
                                    </span>
                                </td>

                                <!-- KOMENTAR -->
                                <td>
                                    <span class="follow-badge following">
                                        <i class="fa-solid fa-comment"></i>
                                        {{ number_format($pengguna->total_komentar ?? 0) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-user-group"></i>
                                        Belum ada pengguna yang terdaftar.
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

        <a href="{{ route('admin.pengguna') }}" class="active">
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

        function cariPengguna() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const baris = document.querySelectorAll('.baris-pengguna');

            baris.forEach(function(row) {
                const teks = row.innerText.toLowerCase();
                row.style.display = teks.includes(input) ? '' : 'none';
            });
        }

        document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>

</body>
</html>
