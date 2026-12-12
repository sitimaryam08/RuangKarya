<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | Ruang Karya</title>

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

        button, select {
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
            padding-top: 20px;
        }

        .admin-sidebar-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff0f0;
            padding: 11px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .admin-sidebar-profile img,
        .sidebar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid #e8caca;
        }

        .sidebar-avatar {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #8e2029;
            color: white;
            font-weight: 700;
        }

        .admin-sidebar-profile strong {
            display: block;
            font-size: 12px;
            color: #38282c;
        }

        .admin-sidebar-profile small {
            color: #9b858b;
            font-size: 10px;
        }

        .logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px;
            background: transparent;
            border: 1px solid #eee2e2;
            border-radius: 11px;
            color: #8e6870;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: #fff0f0;
            color: #8e2029;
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
            content: '\f15c';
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

        /* FILTER */
        .filter-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            margin-bottom: 27px;
        }

        .filter-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .filter-header i {
            color: var(--maroon);
            font-size: 15px;
        }

        .filter-header h3 {
            font-size: 14px;
            font-weight: 700;
        }

        .filter-form {
            display: flex;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 170px;
        }

        .filter-group label {
            color: #655861;
            font-size: 11px;
            font-weight: 700;
        }

        .filter-group select {
            width: 100%;
            min-width: 170px;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: var(--text);
            font-size: 12px;
            outline: none;
        }

        .filter-group select:focus {
            border-color: var(--maroon);
        }

        .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--maroon);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-maroon);
        }

        .btn-light {
            background: white;
            color: #655861;
            border-color: var(--border);
        }

        .btn-light:hover {
            background: var(--pink);
            color: var(--maroon);
        }

        .btn-print {
            background: #edf4ff;
            color: var(--blue);
            border-color: #e1ebfa;
        }

        .btn-print:hover {
            background: #dceaff;
        }

        .period-info {
            margin-top: 17px;
            padding: 11px 13px;
            border-radius: 8px;
            background: var(--pink);
            color: var(--maroon);
            font-size: 11px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* STATISTICS */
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

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            min-width: 0;
            margin-bottom: 25px;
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

        /* CATEGORY */
        .category-list {
            display: flex;
            flex-direction: column;
            gap: 19px;
        }

        .category-item {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .category-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .category-name {
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
        }

        .category-total {
            font-size: 11px;
            color: var(--maroon);
            font-weight: 700;
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: #f5eff2;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #8e1c1c, #c36a6a);
            border-radius: 20px;
            min-width: 0;
        }

        /* TABLE */
        .table-tools {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .table-search {
            position: relative;
            flex: 1;
            min-width: 180px;
            max-width: 300px;
        }

        .table-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 12px;
        }

        .table-search input {
            width: 100%;
            padding: 10px 12px 10px 34px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .table-search input:focus {
            border-color: var(--maroon);
        }

        .table-filter select {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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
            max-width: 190px;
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
            white-space: nowrap;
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

            .filter-panel {
                padding: 16px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group,
            .filter-group select {
                width: 100%;
                min-width: 0;
            }

            .filter-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .filter-actions .btn {
                width: 100%;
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

            .panel {
                padding: 16px;
            }

            .panel-header {
                margin-bottom: 13px;
            }

            .panel-header h3 {
                font-size: 13px;
            }

            .table-tools {
                align-items: stretch;
            }

            .table-search {
                max-width: none;
                width: 100%;
            }

            .table-filter,
            .table-filter select {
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

            .stat-card {
                gap: 11px;
            }

            .mobile-bottom a {
                font-size: 8px;
            }

            .filter-actions {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 769px) {
            .overlay {
                display: none !important;
            }
        }

        /* PRINT */
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white;
                color: #222;
            }

            .sidebar,
            .mobile-header,
            .topbar,
            .overlay,
            .mobile-bottom,
            .filter-panel,
            .table-tools,
            .footer {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 0;
                min-height: auto;
            }

            .page-heading {
                margin-bottom: 15px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .welcome-card {
                background: #8e1c1c !important;
                color: white !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
                margin-bottom: 18px;
                padding: 20px;
            }

            .welcome-card::after {
                display: none;
            }

            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
                margin-bottom: 20px;
            }

            .stat-card,
            .panel {
                box-shadow: none;
                break-inside: avoid;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-icon {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .panel {
                padding: 15px;
                margin-bottom: 18px;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
            }

            th, td {
                font-size: 9px;
                padding: 8px 5px;
            }

            .status {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    @php
        $namaAdmin = isset($admin)
            ? ($admin->nama ?? session('admin_nama', 'Administrator'))
            : session('admin_nama', 'Administrator');

        $fotoAdmin = isset($admin) ? ($admin->foto_profile ?? null) : null;
        $inisial = strtoupper(substr($namaAdmin, 0, 1));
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

            <a href="{{ route('admin.analitik') }}" class="nav-link">
                <i class="fa-solid fa-chart-pie"></i>
                Analitik
            </a>

            <a href="{{ route('admin.laporan') }}" class="nav-link active">
                <i class="fa-solid fa-file-lines"></i>
                Laporan
            </a>

        </nav>

        <!-- PROFIL ADMIN -->
        <div class="sidebar-bottom">

            <a href="{{ route('admin.profil-admin') }}" class="admin-sidebar-profile">

                @if ($fotoAdmin)
                    <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto Admin">
                @else
                    <div class="sidebar-avatar">
                        {{ $inisial }}
                    </div>
                @endif

                <div>
                    <strong>{{ $namaAdmin }}</strong>
                    <small>Administrator</small>
                </div>

            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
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
                {{ $inisial }}
            </div>

        </div>

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="topbar-right">
                <span>{{ $namaAdmin }}</span>

                <div class="topbar-avatar">
                    {{ $inisial }}
                </div>
            </div>

        </div>

        <!-- HEADING -->
        <div class="page-heading">
            <h1>Laporan</h1>
            <p>Lihat dan cetak laporan aktivitas platform Ruang Karya.</p>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">

            <h2>Laporan Ruang Karya</h2>

            <p>
                Halaman ini menampilkan ringkasan data pengguna dan cerita
                yang tersimpan di Ruang Karya. Pilih periode laporan untuk
                melihat data berdasarkan bulan dan tahun tertentu.
            </p>

        </section>

        <!-- FILTER PERIODE -->
        <section class="filter-panel">

            <div class="filter-header">
                <i class="fa-solid fa-filter"></i>
                <h3>Filter Periode Laporan</h3>
            </div>

            <form action="{{ route('admin.laporan') }}" method="GET" class="filter-form">

                <div class="filter-group">
                    <label for="bulan">Bulan</label>

                    <select name="bulan" id="bulan">
                        <option value="">Semua Bulan</option>

                        @foreach($daftarBulan as $nomor => $namaBulan)
                            <option value="{{ $nomor }}"
                                {{ (string)($bulan ?? '') === (string)$nomor ? 'selected' : '' }}>
                                {{ $namaBulan }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="filter-group">
                    <label for="tahun">Tahun</label>

                    <select name="tahun" id="tahun">
                        <option value="">Semua Tahun</option>

                        @foreach($daftarTahun as $tahunItem)
                            <option value="{{ $tahunItem }}"
                                {{ (string)($tahun ?? '') === (string)$tahunItem ? 'selected' : '' }}>
                                {{ $tahunItem }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="filter-actions">

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.laporan') }}" class="btn btn-light">
                        <i class="fa-solid fa-rotate-left"></i>
                        Semua Data
                    </a>

                    <button type="button" class="btn btn-print" onclick="window.print()">
                        <i class="fa-solid fa-print"></i>
                        Cetak Laporan
                    </button>

                </div>

            </form>

            <div class="period-info">
                <i class="fa-solid fa-calendar-days"></i>

                <span>
                    Periode laporan:
                    <strong>{{ $labelPeriode ?? 'Semua Data' }}</strong>
                </span>
            </div>

        </section>

        <!-- RINGKASAN LAPORAN -->
        <div class="section-heading">
            <h3>Ringkasan Laporan</h3>
            <span>{{ $labelPeriode ?? 'Semua Data' }}</span>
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
                    <p>Cerita Dipublikasikan</p>
                    <h2>{{ number_format($totalDipublikasikan ?? 0) }}</h2>
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon icon-orange">
                    <i class="fa-solid fa-file-pen"></i>
                </div>

                <div class="stat-info">
                    <p>Total Draft</p>
                    <h2>{{ number_format($totalDraft ?? 0) }}</h2>
                </div>

            </div>

        </section>

        <!-- REKAP KATEGORI -->
        <div class="section-heading">
            <h3>Rekap Kategori Cerita</h3>
            <span>{{ $labelPeriode ?? 'Semua Data' }}</span>
        </div>

        <section class="panel">

            <div class="panel-header">
                <h3>Jumlah Cerita Berdasarkan Kategori</h3>
                <i class="fa-solid fa-layer-group"></i>
            </div>

            <div class="category-list">

                @forelse($rekapKategori ?? [] as $item)

                    @php
                        $persentase = ($totalKarya ?? 0) > 0
                            ? ($item->total / $totalKarya) * 100
                            : 0;
                    @endphp

                    <div class="category-item">

                        <div class="category-top">

                            <span class="category-name">
                                {{ $item->nama_kategori ?? 'Tanpa Kategori' }}
                            </span>

                            <span class="category-total">
                                {{ number_format($item->total ?? 0) }} cerita
                            </span>

                        </div>

                        <div class="progress-track">
                            <div class="progress-bar"
                                style="width: {{ min(100, $persentase) }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="empty-state">
                        <i class="fa-solid fa-layer-group"></i>
                        Belum ada data kategori cerita.
                    </div>

                @endforelse

            </div>

        </section>

        <!-- RIWAYAT CERITA -->
        <div class="section-heading">
            <h3>Riwayat Cerita</h3>

            <span>
                {{ number_format(($riwayatKarya ?? collect())->count()) }} cerita
            </span>
        </div>

        <section class="panel">

            <div class="panel-header">
                <h3>Daftar Cerita</h3>
                <i class="fa-solid fa-book-open"></i>
            </div>

            <div class="table-tools">

                <div class="table-search">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="searchCerita"
                        placeholder="Cari judul atau pencipta cerita..."
                        onkeyup="filterTable()"
                    >
                </div>

                <div class="table-filter">
                    <select id="filterStatus" onchange="filterTable()">
                        <option value="">Semua Status</option>
                        <option value="draft">Draft</option>
                        <option value="dipublikasikan">Dipublikasikan</option>
                        <option value="lainnya">Status Lainnya</option>
                    </select>
                </div>

            </div>

            <div class="table-wrapper">

                <table id="tabelCerita">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JUDUL CERITA</th>
                            <th>PENCIPTA</th>
                            <th>KATEGORI</th>
                            <th>TANGGAL UPLOAD</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayatKarya ?? [] as $index => $karya)

                            @php
                                $status = strtolower(trim($karya->status ?? ''));

                                $statusPublik = in_array($status, [
                                    'dipublikasikan',
                                    'publik',
                                    'diterbitkan',
                                    'published',
                                    'publish',
                                    'terbit',
                                    'disetujui'
                                ]);

                                if ($status === 'draft') {
                                    $kelasStatus = 'draft';
                                    $kategoriStatus = 'draft';
                                } elseif ($statusPublik) {
                                    $kelasStatus = '';
                                    $kategoriStatus = 'dipublikasikan';
                                } else {
                                    $kelasStatus = 'other';
                                    $kategoriStatus = 'lainnya';
                                }
                            @endphp

                            <tr class="baris-cerita" data-status="{{ $kategoriStatus }}">

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="work-title">
                                        {{ $karya->judul ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $karya->nama_pencipta ?: 'Pengguna' }}
                                </td>

                                <td>
                                    {{ $karya->nama_kategori ?? '-' }}
                                </td>

                                <td>
                                    {{ $karya->tanggal_upload
                                        ? \Carbon\Carbon::parse($karya->tanggal_upload)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="status {{ $kelasStatus }}">
                                        {{ $karya->status ?: 'Tidak diketahui' }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fa-regular fa-folder-open"></i>
                                        Belum ada cerita pada periode ini.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="empty-state" id="hasilKosong" style="display:none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cerita yang kamu cari tidak ditemukan.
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

        <a href="{{ route('admin.laporan') }}" class="active">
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

        function filterTable() {
            const input = document.getElementById('searchCerita');
            const filterStatus = document.getElementById('filterStatus');

            const keyword = input.value.toLowerCase();
            const statusDipilih = filterStatus.value;

            const rows = document.querySelectorAll('.baris-cerita');
            let jumlahTampil = 0;

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const status = row.dataset.status;

                const cocokKeyword = text.includes(keyword);
                const cocokStatus = !statusDipilih || status === statusDipilih;

                if (cocokKeyword && cocokStatus) {
                    row.style.display = '';
                    jumlahTampil++;
                } else {
                    row.style.display = 'none';
                }
            });

            const empty = document.getElementById('hasilKosong');
            empty.style.display = jumlahTampil === 0 ? 'block' : 'none';
        }
    </script>

</body>
</html>