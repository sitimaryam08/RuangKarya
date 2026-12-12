
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Draft Saya | Ruang Karya</title>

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

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--background);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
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
            z-index: 20;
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

        /* BUAT KARYA */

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

        /* PROFIL SIDEBAR */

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

        /* HALAMAN */

        .page {
            margin-left: 240px;
            min-height: 100vh;
            padding: 35px 35px 50px;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--maroon);
            margin-bottom: 8px;
        }

        .heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .success {
            padding: 14px 17px;
            background: #f0f8f0;
            color: #28743b;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        /* DAFTAR DRAFT */

        .draft-list {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .draft-card {
            display: flex;
            align-items: center;
            gap: 25px;
            width: 100%;
            min-height: 190px;
            padding: 22px 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: .2s;
        }

        .draft-card:hover {
            border-color: #d7b5b5;
            box-shadow: 0 5px 18px rgba(80, 30, 30, .05);
        }

        .draft-icon {
            width: 115px;
            min-width: 115px;
            height: 140px;
            border-radius: 11px;
            background: #fff6f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--maroon);
            font-size: 42px;
        }

        .draft-content {
            flex: 1;
            min-width: 0;
        }

        .draft-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .draft-label {
            color: var(--maroon);
            background: #fff5f5;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .draft-date {
            font-size: 11px;
            color: var(--muted);
        }

        .draft-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 8px;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .draft-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .draft-meta {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 15px;
        }

        .draft-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .continue-btn,
        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            padding: 10px 17px;
            border-radius: 22px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .continue-btn {
            background: var(--maroon);
            color: white;
            border: none;
        }

        .continue-btn:hover {
            background: var(--maroon-dark);
        }

        .delete-btn {
            background: white;
            color: #b33b3b;
            border: 1px solid #e8caca;
        }

        .delete-btn:hover {
            background: #fff3f3;
            border-color: #b33b3b;
        }

        /* KOSONG */

        .empty {
            text-align: center;
            padding: 75px 20px;
            border: 1px dashed var(--border);
            border-radius: 14px;
            background: white;
        }

        .empty i {
            font-size: 42px;
            color: #c9b6b6;
            margin-bottom: 18px;
        }

        .empty h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 9px;
        }

        .empty p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .write-btn {
            display: inline-block;
            text-decoration: none;
            color: white;
            background: var(--maroon);
            padding: 11px 20px;
            border-radius: 22px;
            font-size: 13px;
            font-weight: 600;
        }

        .write-btn:hover {
            background: var(--maroon-dark);
        }

        /* HEADER MOBILE */

        .mobile-header {
            display: none;
        }

        .mobile-brand {
            font-family: 'Playfair Display', serif;
            color: var(--maroon);
            font-size: 21px;
            font-weight: 700;
        }

        .menu-toggle {
            border: 0;
            background: transparent;
            color: var(--maroon);
            font-size: 20px;
            padding: 7px;
        }

        /* OVERLAY */

        .overlay {
            display: none;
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
            color: var(--text);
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

        @media (max-width: 1120px) and (min-width: 769px) {
            .sidebar {
                width: 195px;
            }

            .page {
                margin-left: 195px;
                padding: 30px 22px 45px;
            }
        }

        /* MOBILE */

        @media (max-width: 768px) {

            body {
                padding-bottom: 80px;
            }

            /* SIDEBAR MOBILE */

            .sidebar {
                display: flex;
                width: 260px;
                max-width: 85%;
                transform: translateX(-100%);
                z-index: 40;
                transition: transform .3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            /* OVERLAY MOBILE */

            .overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(30, 15, 20, .4);
                opacity: 0;
                visibility: hidden;
                z-index: 39;
                transition: opacity .3s ease, visibility .3s ease;
            }

            .overlay.show {
                opacity: 1;
                visibility: visible;
            }

            /* AREA HALAMAN MOBILE */

            .page {
                margin-left: 0;
                padding: 0 0 85px;
                min-height: 100vh;
            }

            /* HEADER MOBILE */

            .mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: sticky;
                top: 0;
                z-index: 25;
                height: 62px;
                padding: 0 17px;
                margin: 0 0 15px;
                background: white;
                border-bottom: 1px solid var(--border);
            }

            .mobile-header .avatar {
                flex: 0 0 38px;
            }

            /* KONTEN MOBILE */

            .container {
                padding: 15px 17px 95px;
            }

            .heading {
                margin-bottom: 23px;
            }

            .heading h1 {
                font-size: 25px;
            }

            .heading p {
                font-size: 12px;
            }

            /* CARD DRAFT MOBILE */

            .draft-list {
                gap: 13px;
            }

            .draft-card {
                align-items: flex-start;
                gap: 13px;
                padding: 14px;
                min-height: auto;
            }

            .draft-icon {
                width: 65px;
                min-width: 65px;
                height: 85px;
                font-size: 27px;
            }

            .draft-content {
                min-width: 0;
            }

            .draft-card h3 {
                font-size: 17px;
            }

            .draft-card p {
                font-size: 11px;
                line-height: 1.6;
            }

            .draft-top {
                flex-wrap: wrap;
                margin-bottom: 9px;
            }

            .draft-label {
                font-size: 9px;
                padding: 5px 9px;
            }

            .draft-date {
                font-size: 9px;
            }

            .draft-meta {
                font-size: 10px;
            }

            .draft-actions {
                gap: 7px;
            }

            .continue-btn,
            .delete-btn {
                padding: 9px 11px;
                font-size: 10px;
            }

            /* NAVIGASI BAWAH MOBILE */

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
                font-size: 9px;
            }

            .mobile-bottom i {
                font-size: 17px;
            }

            .mobile-bottom a.active {
                color: var(--maroon);
                font-weight: 700;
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

            /* KONTEN KOSONG */

            .empty {
                padding: 55px 15px;
            }

            .empty h3 {
                font-size: 20px;
            }

            .empty p {
                font-size: 12px;
            }
        }

        @media (max-width: 620px) {
            .container {
                padding: 15px 12px 95px;
            }

            .draft-card {
                gap: 10px;
                padding: 12px;
            }

            .draft-icon {
                width: 55px;
                min-width: 55px;
                height: 75px;
                font-size: 24px;
            }

            .continue-btn,
            .delete-btn {
                padding: 8px 9px;
                font-size: 9px;
            }
        }

        @media (min-width: 769px) {
            .overlay,
            .mobile-header,
            .mobile-bottom {
                display: none !important;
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

    <a href="{{ route('aktivitas') }}" class="nav-link">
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

    <a href="{{ route('karya.draft') }}" class="nav-link active">
        <i class="fa-regular fa-file-lines"></i>
        Draft Saya
    </a>

    <a href="{{ route('karya.saya') }}" class="nav-link">
        <i class="fa-regular fa-folder-open"></i>
        Karya Saya
    </a>

    <div class="create-wrap">

        <button type="button" class="create-button" id="createButton">
            <i class="fa-solid fa-plus"></i>
            Buat Karya
            <i class="fa-solid fa-chevron-down"></i>
        </button>

        <div class="create-menu" id="createMenu">

            <a href="{{ route('karya.cerita') }}?jenis=cerpen" class="create-option">
                <i class="fa-solid fa-book-open"></i>
                Cerpen
            </a>

            <a href="{{ route('karya.cerita') }}?jenis=puisi" class="create-option">
                <i class="fa-solid fa-feather-pointed"></i>
                Puisi
            </a>

        </div>

    </div>

    <div class="sidebar-footer">

        <a href="{{ route('profil.show') }}" class="user-mini">

            <div class="avatar">

                @if ($fotoProfilTersedia)
                    <img src="{{ asset('storage/' . $me->foto_profile) }}" alt="Foto profil">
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

<!-- OVERLAY MOBILE -->

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- HALAMAN DRAFT -->

<main class="page">

    <!-- HEADER MOBILE -->

    <div class="mobile-header">

        <button type="button" class="menu-toggle"
                onclick="toggleSidebar()"
                aria-label="Buka menu">

            <i class="fa-solid fa-bars"></i>

        </button>

        <div class="mobile-brand">Ruang Karya</div>

        <a href="{{ route('profil.show') }}" class="avatar">

            @if ($fotoProfilTersedia)
                <img src="{{ asset('storage/' . $me->foto_profile) }}" alt="Foto Profil">
            @else
                {{ $myInitial }}
            @endif

        </a>

    </div>

    <div class="container">

        <div class="heading">
            <h1>Draft Saya</h1>
            <p>Kumpulan karya yang kamu simpan dan belum diterbitkan.</p>
        </div>

        @if (session('success'))

            <div class="success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>

        @endif

        @if ($drafts->count() > 0)

            <div class="draft-list">

                @foreach ($drafts as $draft)

                    <div class="draft-card">

                        <div class="draft-icon">
                            <i class="fa-regular fa-file-lines"></i>
                        </div>

                        <div class="draft-content">

                            <div class="draft-top">

                                <span class="draft-label">
                                    <i class="fa-regular fa-file-lines"></i>
                                    Draft
                                </span>

                                <span class="draft-date">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($draft->tanggal_upload)->format('d M Y') }}
                                </span>

                            </div>

                            <h3>
                                {{ $draft->judul ?: 'Tanpa Judul' }}
                            </h3>

                            <p>
                                {{ $draft->deskripsi ?: 'Belum ada deskripsi untuk karya ini.' }}
                            </p>

                            <div class="draft-meta">

                                <i class="fa-regular fa-folder"></i>
                                {{ $draft->kategori->nama_kategori ?? 'Karya' }}

                                @if ($draft->genre)
                                    &nbsp; · &nbsp; {{ $draft->genre }}
                                @endif

                            </div>

                            <div class="draft-actions">

                                <a href="{{ route('karya.draft.edit', $draft->id_karya) }}"
                                   class="continue-btn">

                                    <i class="fa-solid fa-pen"></i>
                                    Lanjutkan Menulis

                                </a>

                                <form
                                    action="{{ route('karya.draft.hapus', $draft->id_karya) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus draft ini? Draft yang dihapus tidak dapat dikembalikan.');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">

                                        <i class="fa-solid fa-trash"></i>
                                        Hapus Draft

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">

                <i class="fa-regular fa-file-lines"></i>

                <h3>Belum Ada Draft</h3>

                <p>
                    Tulisan yang kamu simpan sebagai draft akan muncul di sini.
                </p>

                <a href="{{ route('home') }}" class="write-btn">
                    Mulai Menulis
                </a>

            </div>

        @endif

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

        <button type="button" id="mobileCreateButton">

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

    <a href="{{ route('aktivitas') }}">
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

    /* DROPDOWN DESKTOP */

    const createButton = document.getElementById('createButton');
    const createMenu = document.getElementById('createMenu');

    if (createButton && createMenu) {

        createButton.addEventListener('click', function(event) {

            event.stopPropagation();

            const isOpen = createMenu.classList.toggle('show');

            createButton.setAttribute('aria-expanded', isOpen);

        });

        document.addEventListener('click', function(event) {

            if (
                !createMenu.contains(event.target) &&
                !createButton.contains(event.target)
            ) {

                createMenu.classList.remove('show');
                createButton.setAttribute('aria-expanded', 'false');

            }

        });

    }

    /* DROPDOWN MOBILE */

    const mobileButton = document.getElementById('mobileCreateButton');
    const mobileMenu = document.getElementById('mobileCreateMenu');

    if (mobileButton && mobileMenu) {

        mobileButton.addEventListener('click', function(event) {

            event.preventDefault();
            event.stopPropagation();

            const isOpen = mobileMenu.classList.toggle('show');

            mobileButton.setAttribute('aria-expanded', isOpen);

        });

        document.addEventListener('click', function(event) {

            if (
                !mobileMenu.contains(event.target) &&
                !mobileButton.contains(event.target)
            ) {

                mobileMenu.classList.remove('show');
                mobileButton.setAttribute('aria-expanded', 'false');

            }

        });

    }

</script>

</body>
</html>
