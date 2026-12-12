
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Karya | Aktivitas</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --maroon: #8e1c1c;
            --maroon-dark: #713030;
            --pink: #fff0f0;
            --background: #faf8f8;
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

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--background);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        button {
            cursor: pointer;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            padding: 26px 17px;
            background: white;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 30;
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

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #655861;
            font-size: 13px;
            transition: .2s;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 16px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--maroon);
            background: var(--pink);
        }

        .nav-link.active {
            font-weight: 700;
        }

        /* DROPDOWN BUAT KARYA */

        .create-wrap {
            position: relative;
        }

        .create-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 13px 10px;
            border: 0;
            border-radius: 10px;
            color: white;
            background: var(--maroon);
            font-weight: 700;
            font-size: 13px;
        }

        .create-button:hover {
            background: var(--maroon-dark);
        }

        .create-menu {
            display: none;
            position: absolute;
            z-index: 1000;
            bottom: calc(100% + 10px);
            left: 0;
            width: 100%;
            padding: 7px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 30px #36232b17;
        }

        .create-menu.show,
        .mobile-create-menu.show {
            display: block;
        }

        .create-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 10px;
            border-radius: 8px;
            font-size: 13px;
        }

        .create-option i {
            width: 19px;
            color: var(--maroon);
        }

        .create-option:hover {
            background: var(--pink);
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .user-mini {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 10px 5px 15px;
            border-radius: 10px;
        }

        .user-mini:hover {
            background: var(--pink);
        }

        .avatar {
            display: grid;
            place-items: center;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            overflow: hidden;
            background: var(--pink);
            color: var(--maroon);
            border-radius: 50%;
            font-weight: 700;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-details {
            min-width: 0;
        }

        .user-details strong {
            display: block;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .user-details small {
            display: block;
            color: var(--muted);
            margin-top: 4px;
            font-size: 10px;
        }

        /* OVERLAY */

        .overlay {
            display: none;
        }

        /* HALAMAN */

        .page {
            margin-left: 260px;
            padding: 25px 28px;
            min-height: 100vh;
        }

        /* HEADER DESKTOP */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            width: 100%;
        }

        .topbar-search {
            width: 700px;
            max-width: 100%;
            transform: translateX(-150px);
        }

        .topbar-search form {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 14px;
            transition: .2s;
        }

        .topbar-search form:focus-within {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px #8e1c1c10;
        }

        .topbar-search i {
            color: var(--muted);
            font-size: 14px;
        }

        .topbar-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: none;
            background: transparent;
            font-size: 12px;
            color: var(--text);
        }

        .topbar-search button {
            border: 0;
            background: transparent;
            color: var(--maroon);
        }

        /* JUDUL HALAMAN */

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            margin-bottom: 6px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        /* PANEL AKTIVITAS */

        .activity-panel {
            max-width: 900px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 20px;
        }

        .activity-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .activity-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .activity-heading span {
            color: var(--muted);
            font-size: 11px;
        }

        /* FILTER */

        .tabs {
            display: flex;
            gap: 7px;
            overflow-x: auto;
            border-bottom: 1px solid var(--border);
            margin-bottom: 15px;
            scrollbar-width: none;
        }

        .tabs::-webkit-scrollbar {
            display: none;
        }

        .tab-button {
            flex-shrink: 0;
            border: 0;
            background: transparent;
            color: var(--muted);
            padding: 11px 13px;
            font-size: 12px;
            border-bottom: 2px solid transparent;
        }

        .tab-button.active {
            color: var(--maroon);
            border-bottom-color: var(--maroon);
            font-weight: 700;
        }

        /* ITEM AKTIVITAS */

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px 12px;
            border-bottom: 1px solid var(--border);
            transition: .2s;
        }

        .activity-item:last-child {
            border-bottom: 0;
        }

        .activity-item:hover {
            background: #fdf8fa;
            border-radius: 10px;
        }

        .activity-user {
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 50%;
            background: var(--pink);
            color: var(--maroon);
            font-weight: 700;
        }

        .activity-user img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .activity-content {
            flex: 1;
            min-width: 0;
        }

        .activity-description {
            font-size: 12px;
            line-height: 1.8;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .activity-name {
            font-weight: 700;
            color: var(--text);
        }

        .activity-name:hover {
            color: var(--maroon);
            text-decoration: underline;
        }

        .activity-work {
            color: var(--maroon);
            font-weight: 700;
        }

        .activity-time {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .comment-content {
            margin-top: 8px;
            padding: 10px 12px;
            background: #fcf7f8;
            border-radius: 8px;
            color: #75666d;
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .activity-icon {
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-size: 12px;
        }

        .icon-like {
            background: #fff0f0;
            color: #d34d65;
        }

        .icon-favorit {
            background: #fff5e9;
            color: #d99a38;
        }

        .icon-komentar {
            background: #f0efff;
            color: #7770c7;
        }

        .icon-pengikut {
            background: #edf6ff;
            color: #4388c8;
        }

        .icon-karya {
            background: #edf8ef;
            color: #4d9b62;
        }

        /* KOSONG */

        .empty {
            padding: 35px 15px;
            text-align: center;
            color: var(--muted);
        }

        .empty i {
            font-size: 28px;
            color: #c9a4ac;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: var(--text);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            margin-bottom: 7px;
        }

        .empty p {
            font-size: 11px;
            line-height: 1.7;
        }

        .activity-item[hidden],
        .empty-filter[hidden] {
            display: none !important;
        }

        /* HEADER MOBILE */

        .mobile-header {
            display: none;
        }

        .mobile-brand {
            font-family: 'Playfair Display', serif;
            color: var(--maroon);
            font-size: 20px;
            font-weight: 700;
        }

        .menu-toggle {
            border: 0;
            background: none;
            color: var(--maroon);
            font-size: 20px;
            width: 35px;
            text-align: left;
        }

        /* NAVIGASI MOBILE */

        .mobile-bottom {
            display: none;
        }

        .mobile-create-wrap {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .mobile-create-menu {
            display: none;
            position: absolute;
            bottom: calc(100% + 12px);
            left: 50%;
            transform: translateX(-50%);
            width: 180px;
            padding: 7px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 30px #36232b17;
            z-index: 100;
        }

        .mobile-create-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 10px;
            border-radius: 8px;
            font-size: 13px;
        }

        .mobile-create-menu a i {
            width: 19px;
            color: var(--maroon);
        }

        .mobile-create-menu a:hover {
            background: var(--pink);
        }

        /* TABLET */

        @media (max-width: 1120px) {
            .sidebar {
                width: 195px;
            }

            .page {
                margin-left: 195px;
                padding: 22px;
            }

            .topbar-search {
                transform: none;
            }
        }

        /* TABLET KECIL */

        @media (max-width: 850px) {
            .activity-panel {
                max-width: 100%;
            }
        }

        /* MOBILE */

        @media (max-width: 768px) {

            body {
                padding-bottom: 80px;
            }

            .sidebar {
                width: 260px;
                transform: translateX(-100%);
                z-index: 40;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(30, 15, 20, .4);
                z-index: 39;
                opacity: 0;
                visibility: hidden;
                transition: .3s;
            }

            .overlay.show {
                opacity: 1;
                visibility: visible;
            }

            .page {
                margin-left: 0;
                padding: 0 0 85px;
            }

            .mobile-header {
                height: 62px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 17px;
                background: white;
                border-bottom: 1px solid var(--border);
                position: sticky;
                top: 0;
                z-index: 25;
            }

            .mobile-header .avatar {
                width: 33px;
                height: 33px;
                flex: 0 0 33px;
                text-decoration: none;
            }

            .mobile-content {
                padding: 15px 17px 95px;
            }

            .topbar {
                display: flex;
                margin-bottom: 20px;
            }

            .topbar-search {
                width: 100%;
                max-width: 100%;
                transform: none;
            }

            .topbar-search form {
                width: 100%;
                padding: 10px 12px;
            }

            .page-heading {
                margin-bottom: 22px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .activity-panel {
                padding: 15px;
            }

            .activity-heading h2 {
                font-size: 17px;
            }

            .activity-heading span {
                font-size: 10px;
            }

            .activity-item {
                gap: 9px;
                padding: 14px 5px;
            }

            .activity-user {
                width: 36px;
                height: 36px;
                flex-basis: 36px;
            }

            .activity-description {
                font-size: 11px;
                line-height: 1.7;
            }

            .activity-time {
                font-size: 9px;
            }

            .comment-content {
                font-size: 10px;
                padding: 9px 10px;
            }

            .activity-icon {
                width: 28px;
                height: 28px;
                flex-basis: 28px;
                font-size: 10px;
            }

            .tab-button {
                padding: 10px 11px;
                font-size: 11px;
            }

            /* NAVIGASI BAWAH */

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
                z-index: 35;
                padding: 5px 3px;
                padding-bottom: max(5px, env(safe-area-inset-bottom));
            }

            .mobile-bottom > a,
            .mobile-bottom > .mobile-create-wrap > button {
                display: flex;
                flex: 1;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                border: 0;
                background: transparent;
                color: var(--muted);
                font-family: 'DM Sans', sans-serif;
                font-size: 9px;
                text-decoration: none;
            }

            .mobile-bottom i {
                font-size: 17px;
            }

            .mobile-bottom a.active {
                color: var(--maroon);
                font-weight: 700;
            }

            .mobile-create-wrap {
                flex: 1;
                position: relative;
                display: flex;
                justify-content: center;
            }

            .mobile-bottom .plus {
                width: 35px;
                height: 30px;
                display: grid;
                place-items: center;
                color: white;
                border-radius: 8px;
                background: var(--maroon);
                font-size: 17px;
            }
        }

        /* MOBILE KECIL */

        @media (max-width: 620px) {
            .mobile-content {
                padding: 15px 12px 95px;
            }

            .activity-panel {
                padding: 13px;
            }

            .activity-heading {
                align-items: flex-start;
            }

            .activity-heading h2 {
                font-size: 16px;
            }

            .activity-heading span {
                font-size: 9px;
                text-align: right;
            }

            .activity-item {
                gap: 8px;
            }

            .activity-user {
                width: 34px;
                height: 34px;
                flex-basis: 34px;
            }

            .activity-icon {
                width: 26px;
                height: 26px;
                flex-basis: 26px;
            }

            .tabs {
                gap: 3px;
            }

            .tab-button {
                padding: 10px 9px;
                font-size: 10px;
            }
        }

        @media (min-width: 769px) {
            .mobile-header {
                display: none !important;
            }

            .overlay {
                display: none !important;
            }

            .mobile-content {
                padding: 0;
            }
        }
    </style>
</head>

<body>

@php
    $me = auth()->user();

    $myName = $me->username ?: $me->nama;
    $myInitial = strtoupper(substr($me->nama ?: 'K', 0, 1));

    $fotoProfilTersedia = $me->foto_profile
        && $me->foto_profile !== 'default.png'
        && \Illuminate\Support\Facades\Storage::disk('public')
            ->exists($me->foto_profile);
@endphp

<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">

    <a href="{{ route('home') }}" class="brand">
        Ruang Karya
        <small>Galeri Digital Cerita</small>
    </a>

    <div class="nav-title">MENU</div>

    <a href="{{ route('home') }}" class="nav-link">
        <i class="fa-solid fa-house"></i>
        Beranda
    </a>

    <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fa-solid fa-chart-line"></i>
        Dashboard
    </a>

    <a href="{{ route('aktivitas') }}" class="nav-link active">
        <i class="fa-solid fa-clock-rotate-left"></i>
        Aktivitas
    </a>

    <a href="{{ route('jelajahi') }}" class="nav-link">
        <i class="fa-solid fa-magnifying-glass"></i>
        Jelajahi
    </a>

    <a href="{{ route('library') }}" class="nav-link">
        <i class="fa-solid fa-book-open"></i>
        Library
    </a>

    <a href="{{ route('karya.draft') }}" class="nav-link">
        <i class="fa-regular fa-file-lines"></i>
        Draft Saya
    </a>

    <a href="{{ route('karya.saya') }}" class="nav-link">
        <i class="fa-regular fa-folder-open"></i>
        Karya Saya
    </a>

    <div class="create-wrap">

        <button type="button" class="create-button"
                id="createButton" aria-expanded="false">
            <i class="fa-solid fa-plus"></i>
            Buat Karya
            <i class="fa-solid fa-chevron-down"></i>
        </button>

        <div class="create-menu" id="createMenu">

            <a href="{{ route('karya.cerita') }}?jenis=cerpen"
               class="create-option">
                <i class="fa-solid fa-book-open"></i>
                Cerpen
            </a>

            <a href="{{ route('karya.cerita') }}?jenis=puisi"
               class="create-option">
                <i class="fa-solid fa-feather-pointed"></i>
                Puisi
            </a>

        </div>
    </div>

    <div class="sidebar-footer">

        <a href="{{ route('profil.show') }}" class="user-mini">

            <div class="avatar">
                @if ($fotoProfilTersedia)
                    <img src="{{ asset('storage/' . $me->foto_profile) }}"
                         alt="Foto profil">
                @else
                    {{ $myInitial }}
                @endif
            </div>

            <div class="user-details">
                <strong>{{ $myName }}</strong>
                <small>Lihat Profil</small>
            </div>

        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="nav-link"
                    style="width:100%;border:0;background:transparent;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Keluar
            </button>
        </form>

    </div>

</aside>

<!-- OVERLAY -->

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- HALAMAN UTAMA -->

<main class="page">

    <!-- HEADER MOBILE -->

    <header class="mobile-header">

        <button type="button" class="menu-toggle"
                onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="mobile-brand">Ruang Karya</div>

        <a href="{{ route('profil.show') }}" class="avatar">
            @if ($fotoProfilTersedia)
                <img src="{{ asset('storage/' . $me->foto_profile) }}"
                     alt="Foto profil">
            @else
                {{ $myInitial }}
            @endif
        </a>

    </header>

    <div class="mobile-content">

        <!-- SEARCH -->

        <header class="topbar">

            <div class="topbar-search">

                <form action="{{ route('jelajahi') }}" method="GET">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="search"
                           name="q"
                           placeholder="Cari karya atau kreator...">

                    <button type="submit" aria-label="Cari">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </form>

            </div>

        </header>

        <!-- JUDUL -->

        <div class="page-heading">
            <h1>Aktivitas</h1>
            <p>Lihat interaksi terbaru pada akun dan karyamu.</p>
        </div>

        <!-- DAFTAR AKTIVITAS -->

        <section class="activity-panel">

            <div class="activity-heading">
                <h2>Aktivitas Terbaru</h2>
                <span>Notifikasi akunmu</span>
            </div>

            <!-- FILTER -->

            <div class="tabs">

                <button class="tab-button active"
                        onclick="filterAktivitas('semua', this)">
                    Semua
                </button>

                <button class="tab-button"
                        onclick="filterAktivitas('pengikut', this)">
                    Pengikut
                </button>

                <button class="tab-button"
                        onclick="filterAktivitas('komentar', this)">
                    Komentar
                </button>

                <button class="tab-button"
                        onclick="filterAktivitas('interaksi', this)">
                    Suka & Favorit
                </button>

                <button class="tab-button"
                        onclick="filterAktivitas('karya_baru', this)">
                    Karya Baru
                </button>

            </div>

            <div id="activityList">

                @forelse ($aktivitas as $item)

                    @php
                        $jenis = $item->jenis;
                        $nama = $item->nama ?? 'Pengguna';

                        $ikon = match ($jenis) {
                            'like' => 'fa-heart',
                            'favorit' => 'fa-bookmark',
                            'komentar' => 'fa-comment',
                            'pengikut' => 'fa-user-plus',
                            'karya_baru' => 'fa-book-open',
                            default => 'fa-bell',
                        };

                        $kelasIkon = match ($jenis) {
                            'like' => 'icon-like',
                            'favorit' => 'icon-favorit',
                            'komentar' => 'icon-komentar',
                            'pengikut' => 'icon-pengikut',
                            'karya_baru' => 'icon-karya',
                            default => '',
                        };

                        $fotoTersedia = !empty($item->foto_profile)
                            && $item->foto_profile !== 'default.png'
                            && \Illuminate\Support\Facades\Storage::disk('public')
                                ->exists($item->foto_profile);
                    @endphp

                    <article class="activity-item"
                             data-jenis="{{ $jenis }}">

                        <!-- FOTO PENGGUNA -->

                        <a href="{{ route('profil.user', $item->id_pengguna) }}"
                           class="activity-user"
                           title="Lihat profil {{ $nama }}">

                            @if ($fotoTersedia)
                                <img src="{{ asset('storage/' . $item->foto_profile) }}"
                                     alt="Foto {{ $nama }}">
                            @else
                                {{ strtoupper(substr($nama, 0, 1)) }}
                            @endif

                        </a>

                        <!-- DESKRIPSI -->

                        <div class="activity-content">

                            <p class="activity-description">

                                @if ($jenis === 'pengikut')

                                    <a href="{{ route('profil.user', $item->id_pengguna) }}"
                                       class="activity-name">
                                        {{ $nama }}
                                    </a>
                                    mulai mengikutimu.

                                @elseif ($jenis === 'like')

                                    <a href="{{ route('profil.user', $item->id_pengguna) }}"
                                       class="activity-name">
                                        {{ $nama }}
                                    </a>
                                    menyukai karyamu
                                    <span class="activity-work">
                                        {{ $item->judul }}
                                    </span>.

                                @elseif ($jenis === 'favorit')

                                    <a href="{{ route('profil.user', $item->id_pengguna) }}"
                                       class="activity-name">
                                        {{ $nama }}
                                    </a>
                                    menyimpan karyamu ke favorit
                                    <span class="activity-work">
                                        {{ $item->judul }}
                                    </span>.

                                @elseif ($jenis === 'komentar')

                                    <a href="{{ route('profil.user', $item->id_pengguna) }}"
                                       class="activity-name">
                                        {{ $nama }}
                                    </a>
                                    mengomentari karyamu
                                    <span class="activity-work">
                                        {{ $item->judul }}
                                    </span>.

                                @elseif ($jenis === 'karya_baru')

                                    <a href="{{ route('profil.user', $item->id_pengguna) }}"
                                       class="activity-name">
                                        {{ $nama }}
                                    </a>
                                    mengunggah karya baru
                                    <span class="activity-work">
                                        {{ $item->judul }}
                                    </span>.

                                @endif

                            </p>

                            @if ($jenis === 'komentar' && !empty($item->isi))
                                <div class="comment-content">
                                    {{ $item->isi }}
                                </div>
                            @endif

                            <span class="activity-time">
                                {{ $item->waktu
                                    ? \Carbon\Carbon::parse($item->waktu)->diffForHumans()
                                    : '' }}
                            </span>

                        </div>

                        <!-- IKON AKTIVITAS -->

                        <div class="activity-icon {{ $kelasIkon }}">
                            <i class="fa-solid {{ $ikon }}"></i>
                        </div>

                    </article>

                @empty

                    <div class="empty">
                        <i class="fa-regular fa-bell"></i>
                        <h3>Belum Ada Aktivitas</h3>
                        <p>Aktivitas terbaru pada akunmu akan muncul di sini.</p>
                    </div>

                @endforelse

                <div class="empty empty-filter" id="emptyFilter" hidden>
                    <i class="fa-regular fa-folder-open"></i>
                    <h3>Belum Ada Aktivitas</h3>
                    <p>Belum ada aktivitas pada kategori ini.</p>
                </div>

            </div>

        </section>

    </div>

</main>

<!-- NAVIGASI MOBILE -->

<nav class="mobile-bottom">

    <a href="{{ route('home') }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('jelajahi') }}">
        <i class="fa-solid fa-magnifying-glass"></i>
        <span>Jelajahi</span>
    </a>

    <div class="mobile-create-wrap">

        <button type="button" id="mobileCreateButton"
                aria-expanded="false">
            <i class="fa-solid fa-plus plus"></i>
            <span>Buat Karya</span>
        </button>

        <div class="mobile-create-menu" id="mobileCreateMenu">

            <a href="{{ route('karya.cerita') }}?jenis=cerpen">
                <i class="fa-solid fa-book-open"></i>
                Cerpen
            </a>

            <a href="{{ route('karya.cerita') }}?jenis=puisi">
                <i class="fa-solid fa-feather-pointed"></i>
                Puisi
            </a>

        </div>

    </div>

    <a href="{{ route('aktivitas') }}" class="active">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Aktivitas</span>
    </a>

    <a href="{{ route('library') }}">
        <i class="fa-solid fa-book-open"></i>
        <span>Library</span>
    </a>

</nav>

<script>

    /* SIDEBAR MOBILE */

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


    /* DROPDOWN DESKTOP */

    const createButton = document.getElementById('createButton');
    const createMenu = document.getElementById('createMenu');

    if (createButton && createMenu) {

        createButton.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = createMenu.classList.toggle('show');

            createButton.setAttribute('aria-expanded', isOpen);
        });

        document.addEventListener('click', function (event) {
            if (!createMenu.contains(event.target) &&
                !createButton.contains(event.target)) {

                createMenu.classList.remove('show');
                createButton.setAttribute('aria-expanded', 'false');
            }
        });
    }


    /* DROPDOWN MOBILE */

    const mobileCreateButton =
        document.getElementById('mobileCreateButton');

    const mobileCreateMenu =
        document.getElementById('mobileCreateMenu');

    if (mobileCreateButton && mobileCreateMenu) {

        mobileCreateButton.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = mobileCreateMenu.classList.toggle('show');

            mobileCreateButton.setAttribute('aria-expanded', isOpen);
        });

        document.addEventListener('click', function (event) {
            if (!mobileCreateMenu.contains(event.target) &&
                !mobileCreateButton.contains(event.target)) {

                mobileCreateMenu.classList.remove('show');
                mobileCreateButton.setAttribute('aria-expanded', 'false');
            }
        });
    }


    /* FILTER AKTIVITAS */

    function filterAktivitas(kategori, tombol) {

        const semuaItem =
            document.querySelectorAll('.activity-item');

        const semuaTombol =
            document.querySelectorAll('.tab-button');

        const emptyFilter =
            document.getElementById('emptyFilter');

        semuaTombol.forEach(function (tab) {
            tab.classList.remove('active');
        });

        tombol.classList.add('active');

        let jumlahTampil = 0;

        semuaItem.forEach(function (item) {

            const jenis = item.dataset.jenis;

            let tampil = false;

            if (kategori === 'semua') {
                tampil = true;
            } else if (kategori === 'interaksi') {
                tampil = jenis === 'like' || jenis === 'favorit';
            } else {
                tampil = jenis === kategori;
            }

            item.hidden = !tampil;

            if (tampil) {
                jumlahTampil++;
            }
        });

        emptyFilter.hidden = jumlahTampil !== 0;
    }

</script>

</body>
</html>
