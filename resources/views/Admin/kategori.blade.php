
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori | Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --maroon: #8e2029;
            --maroon-dark: #681414;
            --pink: #fbefef;
            --background: #fcfafb;
            --white: #ffffff;
            --text: #30252b;
            --muted: #8b7e85;
            --border: #eee6e9;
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

        button, input, textarea {
            font-family: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 240px;
            padding: 26px 17px 20px;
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

        /* PROFIL ADMIN - SAMA DENGAN HALAMAN PROFIL */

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
            min-width: 0;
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

        .admin-sidebar-profile > div:last-child {
            min-width: 0;
            overflow: hidden;
        }

        .admin-sidebar-profile strong {
            display: block;
            font-size: 12px;
            color: #38282c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .admin-sidebar-profile small {
            display: block;
            color: #9b858b;
            font-size: 10px;
            margin-top: 3px;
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
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: #fff0f0;
            color: #8e2029;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 240px;
            padding: 25px 28px;
            min-height: 100vh;
        }

        .mobile-header {
            display: none;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 600;
        }

        .topbar p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .topbar-admin {
            display: flex;
            align-items: center;
            gap: 9px;
            background: white;
            border: 1px solid var(--border);
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .topbar-admin i {
            color: var(--maroon);
        }

        /* STATISTIK */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .stat-icon {
            width: 47px;
            height: 47px;
            border-radius: 12px;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-info p {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .stat-info h2 {
            font-size: 24px;
            font-weight: 700;
        }

        /* PANEL */

        .panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 21px;
            margin-bottom: 20px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .panel-heading p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group {
            min-width: 0;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            background: white;
            color: var(--text);
            font-size: 12px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(142, 28, 28, .07);
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 11px 15px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--maroon);
            color: white;
        }

        .btn-primary:hover {
            background: var(--maroon-dark);
        }

        .btn-edit {
            background: #fff4e5;
            color: #a56818;
        }

        .btn-delete {
            background: #fff0f0;
            color: #b33c3c;
        }

        .btn-cancel {
            background: #f3eff1;
            color: #655861;
        }

        .btn-small {
            padding: 8px 10px;
            font-size: 10px;
        }

        /* ALERT */

        .alert {
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 17px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            background: #edf8f0;
            border: 1px solid #d4ebda;
            color: #286b3c;
        }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #f0d3d3;
            color: #a52c2c;
        }

        .error-list {
            padding-left: 18px;
        }

        /* KATEGORI */

        .category-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .category-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .category-header {
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #fffafa;
            border-bottom: 1px solid var(--border);
        }

        .category-title {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .category-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 17px;
        }

        .category-title h4 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .category-title p {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .category-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-default {
            background: #f2eeee;
            color: #75656b;
        }

        .badge-count {
            background: var(--pink);
            color: var(--maroon);
        }

        /* BAGIAN GENRE */

        .genre-section {
            padding: 20px;
        }

        .genre-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .genre-heading h5 {
            font-size: 13px;
            font-weight: 700;
        }

        .genre-heading h5 i {
            color: var(--maroon);
            margin-right: 5px;
        }

        .genre-heading span {
            font-size: 11px;
            color: var(--muted);
        }

        /* TABEL GENRE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 11px;
            margin-bottom: 18px;
        }

        .genre-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 560px;
        }

        .genre-table thead {
            background: #fff7f7;
        }

        .genre-table th {
            padding: 13px 15px;
            text-align: left;
            color: #79656d;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 1px solid var(--border);
        }

        .genre-table td {
            padding: 13px 15px;
            font-size: 11px;
            border-bottom: 1px solid #f2edef;
            vertical-align: middle;
        }

        .genre-table tbody tr:last-child td {
            border-bottom: none;
        }

        .genre-table tbody tr:hover {
            background: #fffafa;
        }

        .genre-number {
            color: var(--muted);
            width: 55px;
        }

        .genre-name {
            font-weight: 700;
            color: var(--text);
        }

        .genre-description {
            color: var(--muted);
            line-height: 1.6;
        }

        .genre-action-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 7px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: .2s;
            font-size: 11px;
        }

        .action-edit {
            background: #fff4e5;
            color: #a56818;
        }

        .action-edit:hover {
            background: #ffe8c7;
        }

        .action-delete {
            background: #fff0f0;
            color: #b33c3c;
        }

        .action-delete:hover {
            background: #ffe0e0;
        }

        .empty-state {
            text-align: center;
            padding: 25px 15px;
            border: 1px dashed #e8dadd;
            border-radius: 10px;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 17px;
        }

        .empty-state i {
            display: block;
            color: #c6aeb4;
            font-size: 23px;
            margin-bottom: 9px;
        }

        /* TAMBAH GENRE */

        .add-genre {
            padding: 17px;
            background: #fcfafb;
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .add-genre h5 {
            font-size: 12px;
            margin-bottom: 13px;
        }

        .add-genre h5 i {
            color: var(--maroon);
            margin-right: 5px;
        }

        .genre-form {
            display: grid;
            grid-template-columns: 1fr 1.5fr auto;
            gap: 10px;
            align-items: end;
        }

        /* FORM EDIT */

        .edit-form {
            display: none;
            padding: 17px;
            border-top: 1px solid var(--border);
            background: #fffafa;
        }

        .edit-form.show {
            display: block;
        }

        .edit-form .form-grid {
            grid-template-columns: 1fr 1.5fr auto;
        }

        .edit-genre-row {
            display: none;
            background: #fffafa;
        }

        .edit-genre-row.show {
            display: table-row;
        }

        .edit-genre-row td {
            padding: 15px;
        }

        .edit-genre-form {
            padding: 14px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .edit-genre-form form {
            display: grid;
            grid-template-columns: 1fr 1.5fr auto;
            gap: 10px;
            align-items: end;
        }

        .empty-categories {
            text-align: center;
            padding: 35px 15px;
            background: white;
            border: 1px dashed var(--border);
            border-radius: 13px;
            color: var(--muted);
        }

        .empty-categories i {
            display: block;
            font-size: 30px;
            color: #c6aeb4;
            margin-bottom: 12px;
        }

        .empty-categories h4 {
            color: var(--text);
            font-size: 14px;
            margin-bottom: 6px;
        }

        .empty-categories p {
            font-size: 11px;
        }

        /* NAVIGASI MOBILE */

        .sidebar-overlay {
            display: none;
        }

        .mobile-bottom {
            display: none;
        }

        /* TABLET */

        @media (max-width: 1050px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .form-grid,
            .genre-form,
            .edit-genre-form form {
                grid-template-columns: 1fr 1fr;
            }

            .form-grid .btn,
            .genre-form .btn {
                grid-column: 1 / -1;
            }
        }

        /* MOBILE */

        @media (max-width: 768px) {
            .sidebar {
                width: 260px;
                transform: translateX(-100%);
                box-shadow: none;
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 8px 0 30px rgba(0,0,0,.08);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(30, 15, 20, .4);
                z-index: 999;
            }

            .main-content {
                margin-left: 0;
                padding: 17px;
                padding-bottom: 100px;
            }

            .mobile-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 23px;
            }

            .mobile-brand {
                font-family: 'Playfair Display', serif;
                color: var(--maroon);
                font-size: 21px;
                font-weight: 700;
            }

            .menu-toggle {
                width: 39px;
                height: 39px;
                border: 1px solid var(--border);
                background: white;
                color: var(--maroon);
                border-radius: 10px;
                font-size: 17px;
                cursor: pointer;
            }

            .topbar {
                margin-bottom: 20px;
            }

            .topbar h3 {
                font-size: 20px;
            }

            .topbar-admin {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-icon {
                width: 43px;
                height: 43px;
            }

            .stat-info h2 {
                font-size: 21px;
            }

            .panel {
                padding: 16px;
            }

            .panel-heading h3 {
                font-size: 17px;
            }

            .form-grid,
            .genre-form,
            .edit-genre-form form {
                grid-template-columns: 1fr;
            }

            .form-grid .btn,
            .genre-form .btn {
                grid-column: auto;
                width: 100%;
            }

            .category-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .category-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .edit-form .form-grid {
                grid-template-columns: 1fr;
            }

            .genre-section {
                padding: 14px;
            }

            .genre-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
            }

            .table-wrapper {
                margin-bottom: 15px;
            }

            .mobile-bottom {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                align-items: center;
                justify-content: space-around;
                padding: 10px 6px;
                padding-bottom: max(10px, env(safe-area-inset-bottom));
                background: white;
                border-top: 1px solid var(--border);
                z-index: 1100;
            }

            .mobile-bottom a {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                color: #6e5c66;
                font-size: 10px;
                min-width: 55px;
            }

            .mobile-bottom i {
                font-size: 20px;
            }

            .mobile-bottom a.active {
                color: var(--maroon);
                font-weight: 700;
            }
        }

        /* HP KECIL */

        @media (max-width: 380px) {
            .main-content {
                padding: 13px;
                padding-bottom: 100px;
            }

            .stat-card {
                gap: 11px;
            }

            .mobile-bottom a {
                min-width: 48px;
                font-size: 9px;
            }

            .mobile-bottom i {
                font-size: 18px;
            }

            .category-title h4 {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    @php
        $namaAdmin = $admin->nama ?? session('admin_nama', 'Administrator');
        $fotoAdmin = $admin->foto_profile ?? null;
        $inisial = strtoupper(substr($namaAdmin, 0, 1));
    @endphp

    <!-- OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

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

            <a href="{{ route('admin.kategori') }}" class="nav-link active">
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

        <!-- PROFIL ADMIN SAMA DENGAN HALAMAN PROFIL ADMIN -->
        <div class="sidebar-bottom">

            <a href="{{ route('admin.profil-admin') }}" class="admin-sidebar-profile">

                @if ($fotoAdmin)
                    <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto Admin">
                @else
                    <div class="sidebar-avatar">{{ $inisial }}</div>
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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER MOBILE -->
        <div class="mobile-header">
            <div class="mobile-brand">
                Ruang Karya.
            </div>

            <button
                class="menu-toggle"
                type="button"
                onclick="toggleSidebar()"
                aria-label="Buka menu"
            >
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h3>Kategori Karya</h3>
                <p>Kelola jenis karya dan genre di Ruang Karya.</p>
            </div>

            <div class="topbar-admin">
                <i class="fa-solid fa-user-shield"></i>
                {{ $namaAdmin }}
            </div>
        </div>

        <!-- ALERT -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- STATISTIK -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>

                <div class="stat-info">
                    <p>Total Jenis Karya</p>
                    <h2>{{ number_format($totalKategoriKarya ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <div class="stat-info">
                    <p>Total Genre Cerpen</p>
                    <h2>{{ number_format($totalGenreCerpen ?? 0) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>

                <div class="stat-info">
                    <p>Total Genre Puisi</p>
                    <h2>{{ number_format($totalGenrePuisi ?? 0) }}</h2>
                </div>
            </div>

        </div>

        <!-- TAMBAH JENIS KARYA -->
        <section class="panel">

            <div class="panel-heading">
                <div>
                    <h3>Tambah Jenis Karya</h3>
                    <p>Tambahkan jenis karya baru selain Cerpen dan Puisi.</p>
                </div>
            </div>

            <form action="{{ route('admin.kategori.simpan') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label for="nama_kategori">Nama Jenis Karya</label>
                        <input
                            type="text"
                            name="nama_kategori"
                            id="nama_kategori"
                            class="form-control"
                            placeholder="Contoh: Novel"
                            value="{{ old('nama_kategori') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input
                            type="text"
                            name="deskripsi"
                            id="deskripsi"
                            class="form-control"
                            placeholder="Deskripsi jenis karya"
                            value="{{ old('deskripsi') }}"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Jenis
                    </button>

                </div>
            </form>

        </section>

        <!-- DAFTAR JENIS KARYA -->
        <section class="panel">

            <div class="panel-heading">
                <div>
                    <h3>Daftar Jenis Karya dan Genre</h3>
                    <p>Kelola genre untuk setiap jenis karya yang tersedia.</p>
                </div>
            </div>

            @if(isset($kategoriKarya) && $kategoriKarya->count() > 0)

                <div class="category-list">

                    @foreach($kategoriKarya as $jenis)

                        @php
                            $namaJenis = strtolower(trim($jenis->nama_kategori));
                            $jenisBawaan = in_array($namaJenis, ['cerpen', 'puisi']);

                            $daftarGenre = $genrePerKategori->get(
                                $jenis->id_kategori,
                                collect()
                            );
                        @endphp

                        <div class="category-card">

                            <!-- HEADER KATEGORI -->
                            <div class="category-header">

                                <div class="category-title">

                                    <div class="category-icon">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>

                                    <div>
                                        <h4>{{ $jenis->nama_kategori }}</h4>

                                        <p>
                                            {{ $jenis->deskripsi ?: 'Belum ada deskripsi jenis karya.' }}
                                        </p>

                                        <span class="badge badge-count">
                                            {{ $daftarGenre->count() }} Genre
                                        </span>
                                    </div>

                                </div>

                                <div class="category-actions">

                                    @if($jenisBawaan)

                                        <span class="badge badge-default">
                                            <i class="fa-solid fa-lock"></i>
                                            Bawaan
                                        </span>

                                    @else

                                        <button
                                            type="button"
                                            class="btn btn-edit btn-small"
                                            onclick="toggleTypeEdit({{ $jenis->id_kategori }})"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                            Edit
                                        </button>

                                        <form
                                            action="{{ route('admin.kategori.hapus', $jenis->id_kategori) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jenis karya ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete btn-small">
                                                <i class="fa-solid fa-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    @endif

                                </div>

                            </div>

                            <!-- FORM EDIT JENIS KARYA -->
                            @if(!$jenisBawaan)

                                <div class="edit-form" id="edit-type-{{ $jenis->id_kategori }}">

                                    <form
                                        action="{{ route('admin.kategori.update', $jenis->id_kategori) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <div class="form-grid">

                                            <div class="form-group">
                                                <label>Nama Jenis Karya</label>
                                                <input
                                                    type="text"
                                                    name="nama_kategori"
                                                    class="form-control"
                                                    value="{{ $jenis->nama_kategori }}"
                                                    required
                                                >
                                            </div>

                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <input
                                                    type="text"
                                                    name="deskripsi"
                                                    class="form-control"
                                                    value="{{ $jenis->deskripsi }}"
                                                >
                                            </div>

                                            <div style="display:flex;gap:7px;">
                                                <button type="submit" class="btn btn-primary">
                                                    Simpan
                                                </button>

                                                <button
                                                    type="button"
                                                    class="btn btn-cancel"
                                                    onclick="toggleTypeEdit({{ $jenis->id_kategori }})"
                                                >
                                                    Batal
                                                </button>
                                            </div>

                                        </div>
                                    </form>

                                </div>

                            @endif

                            <!-- BAGIAN TABEL GENRE -->
                            <div class="genre-section">

                                <div class="genre-heading">

                                    <h5>
                                        <i class="fa-solid fa-tags"></i>
                                        Genre {{ $jenis->nama_kategori }}
                                    </h5>

                                    <span>
                                        {{ $daftarGenre->count() }} genre tersedia
                                    </span>

                                </div>

                                @if($daftarGenre->count() > 0)

                                    <div class="table-wrapper">

                                        <table class="genre-table">

                                            <thead>
                                                <tr>
                                                    <th style="width:60px;">No.</th>
                                                    <th style="width:25%;">Nama Genre</th>
                                                    <th>Deskripsi</th>
                                                    <th style="width:110px;">Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach($daftarGenre as $index => $item)

                                                    <tr>
                                                        <td class="genre-number">
                                                            {{ $index + 1 }}
                                                        </td>

                                                        <td class="genre-name">
                                                            {{ $item->nama_genre }}
                                                        </td>

                                                        <td class="genre-description">
                                                            {{ $item->deskripsi ?: 'Tidak ada deskripsi.' }}
                                                        </td>

                                                        <td>
                                                            <div class="genre-action-buttons">

                                                                <button
                                                                    type="button"
                                                                    class="action-btn action-edit"
                                                                    onclick="toggleGenreEdit({{ $item->id_genre }})"
                                                                    title="Edit genre"
                                                                >
                                                                    <i class="fa-solid fa-pen"></i>
                                                                </button>

                                                                <form
                                                                    action="{{ route('admin.genre.hapus', $item->id_genre) }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('Yakin ingin menghapus genre ini?')"
                                                                >
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button
                                                                        type="submit"
                                                                        class="action-btn action-delete"
                                                                        title="Hapus genre"
                                                                    >
                                                                        <i class="fa-solid fa-trash"></i>
                                                                    </button>
                                                                </form>

                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <!-- FORM EDIT GENRE -->
                                                    <tr
                                                        class="edit-genre-row"
                                                        id="edit-genre-{{ $item->id_genre }}"
                                                    >
                                                        <td colspan="4">

                                                            <div class="edit-genre-form">

                                                                <form
                                                                    action="{{ route('admin.genre.update', $item->id_genre) }}"
                                                                    method="POST"
                                                                >
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <div class="form-group">
                                                                        <label>Nama Genre</label>
                                                                        <input
                                                                            type="text"
                                                                            name="nama_genre"
                                                                            class="form-control"
                                                                            value="{{ $item->nama_genre }}"
                                                                            required
                                                                        >
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label>Deskripsi Genre</label>
                                                                        <input
                                                                            type="text"
                                                                            name="deskripsi"
                                                                            class="form-control"
                                                                            value="{{ $item->deskripsi }}"
                                                                        >
                                                                    </div>

                                                                    <div style="display:flex;gap:7px;">
                                                                        <button type="submit" class="btn btn-primary btn-small">
                                                                            <i class="fa-solid fa-check"></i>
                                                                            Simpan
                                                                        </button>

                                                                        <button
                                                                            type="button"
                                                                            class="btn btn-cancel btn-small"
                                                                            onclick="toggleGenreEdit({{ $item->id_genre }})"
                                                                        >
                                                                            Batal
                                                                        </button>
                                                                    </div>

                                                                </form>

                                                            </div>

                                                        </td>
                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                @else

                                    <div class="empty-state">
                                        <i class="fa-solid fa-tags"></i>
                                        Belum ada genre untuk jenis karya ini.
                                    </div>

                                @endif

                                <!-- TAMBAH GENRE -->
                                <div class="add-genre">

                                    <h5>
                                        <i class="fa-solid fa-plus"></i>
                                        Tambah Genre {{ $jenis->nama_kategori }}
                                    </h5>

                                    <form
                                        action="{{ route('admin.genre.simpan', $jenis->id_kategori) }}"
                                        method="POST"
                                        class="genre-form"
                                    >
                                        @csrf

                                        <div class="form-group">
                                            <label>Nama Genre</label>
                                            <input
                                                type="text"
                                                name="nama_genre"
                                                class="form-control"
                                                placeholder="Contoh: Romantis"
                                                required
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Deskripsi Genre</label>
                                            <input
                                                type="text"
                                                name="deskripsi"
                                                class="form-control"
                                                placeholder="Deskripsi genre"
                                            >
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa-solid fa-plus"></i>
                                            Tambah Genre
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-categories">
                    <i class="fa-solid fa-layer-group"></i>
                    <h4>Belum Ada Jenis Karya</h4>
                    <p>Tambahkan jenis karya terlebih dahulu.</p>
                </div>

            @endif

        </section>

    </main>

    <!-- NAVIGASI BAWAH MOBILE -->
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

        <a href="{{ route('admin.laporan') }}">
            <i class="fa-solid fa-file-lines"></i>
            <span>Laporan</span>
        </a>

    </nav>

    <!-- JAVASCRIPT -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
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

        function toggleTypeEdit(id) {
            const form = document.getElementById('edit-type-' + id);

            if (form) {
                form.classList.toggle('show');
            }
        }

        function toggleGenreEdit(id) {
            const form = document.getElementById('edit-genre-' + id);

            if (form) {
                form.classList.toggle('show');
            }
        }
    </script>

</body>
</html>
