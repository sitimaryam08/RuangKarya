<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Karya | Karya Saya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --maroon: #8e1c1c;
            --maroon-dark: #713030;
            --pink: #fff0f0;
            --background: #fcfafb;
            --white: #ffffff;
            --text: #30252b;
            --muted: #8b7e85;
            --border: #eee6e9;
            --danger: #c03939;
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

        /* OVERLAY SIDEBAR */

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30, 15, 20, .4);
            z-index: 19;
        }

        /* HALAMAN */

        .page {
            margin-left: 240px;
            padding: 30px;
            min-height: 100vh;
        }

        .mobile-header {
            display: none;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: var(--maroon);
            margin-bottom: 8px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 13px;
        }

        /* NOTIFIKASI */

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            color: #286b43;
            background: #eaf8ef;
            border: 1px solid #ccebd6;
        }

        .alert-error {
            color: #a52d2d;
            background: #fff0f0;
            border: 1px solid #f1d0d0;
        }

        /* FILTER */

        .filter-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .filter-chip {
            display: inline-flex;
            align-items: center;
            padding: 12px 18px;
            border: 0;
            border-radius: 12px;
            background: #f0edef;
            color: #655861;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .filter-chip:hover,
        .filter-chip.active {
            background: var(--maroon);
            color: white;
        }

        /* JUDUL BAGIAN */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 25px 0 16px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .work-count {
            color: var(--muted);
            font-size: 11px;
        }

        /* DAFTAR KARYA */

        .work-grid {
            display: flex;
            flex-direction: column;
            gap: 0;
            width: 100%;
        }

        .work-card {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            width: 100%;
            min-width: 0;
            padding: 22px 5px;
            border: none;
            border-bottom: 1px solid var(--border);
            border-radius: 0;
            background: transparent;
            transition: background .2s;
        }

        .work-card:first-child {
            padding-top: 10px;
        }

        .work-card:hover {
            background: #fff8fa;
        }

        .work-info {
            flex: 1;
            min-width: 0;
            padding: 0;
            order: 1;
        }

        .work-info h3 {
            margin-bottom: 8px;
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .work-info p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* KATEGORI DAN GENRE */

        .work-tags {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-bottom: 9px;
        }

        .tag {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #f9e9ed;
            color: var(--maroon);
            font-size: 10px;
            font-weight: 600;
        }

        .genre-tag {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #ead5dc;
            border-radius: 20px;
            background: white;
            color: var(--maroon);
            font-size: 10px;
            font-weight: 600;
        }

        /* PENULIS DAN TANGGAL */

        .work-author {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            font-size: 12px;
            color: #6c5c65;
            margin-top: 12px;
        }

        /* TOMBOL BACA */

        .read-more {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--maroon);
            font-weight: 700;
            font-size: 12px;
            margin-top: 12px;
        }

        .read-more:hover {
            color: var(--maroon-dark);
        }

        /* GAMBAR */

        .work-image,
        .work-placeholder {
            display: grid;
            place-items: center;
            flex: 0 0 180px;
            width: 180px;
            height: 125px;
            object-fit: cover;
            border-radius: 7px;
            background: linear-gradient(135deg, #f9edf2, #f0dce5);
            color: var(--maroon);
            font-size: 35px;
            order: 2;
        }

        .work-image-link {
            display: block;
            flex: 0 0 180px;
            width: 180px;
            order: 2;
        }

        .work-image-link .work-image,
        .work-image-link .work-placeholder {
            width: 100%;
            height: 125px;
        }

        /* LIKE, KOMENTAR, SIMPAN */

        .work-stats {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .stat-form {
            display: inline-flex;
            align-items: center;
            margin: 0;
        }

        .stat-button,
        .stat-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 0;
            border: none;
            background: transparent;
            color: #82747c;
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .stat-button:hover,
        .stat-link:hover {
            color: var(--maroon);
        }

        .stat-button i,
        .stat-link i {
            font-size: 15px;
        }

        .stat-button.liked,
        .stat-button.saved {
            color: var(--maroon);
        }

        .stat-count {
            font-size: 11px;
            font-weight: 600;
        }

        /* TOMBOL EDIT DAN HAPUS */

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
        }

        .edit-button,
        .delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .edit-button {
            border: 1px solid #ead5dc;
            background: var(--pink);
            color: var(--maroon);
        }

        .edit-button:hover {
            background: var(--maroon);
            color: white;
            border-color: var(--maroon);
        }

        .delete-form {
            display: inline-flex;
            margin: 0;
        }

        .delete-button {
            border: 1px solid #f0d4d4;
            background: #fff7f7;
            color: var(--danger);
        }

        .delete-button:hover {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
        }

        /* KARTU PUISI */

        .work-card.puisi-card {
            display: block;
            width: 100%;
            padding: 18px 20px;
            margin: 12px 0;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.03);
        }

        .work-card.puisi-card:first-child {
            padding-top: 18px;
        }

        .puisi-card:hover {
            background: #ffffff;
            border-color: #d9cfd3;
            box-shadow: 0 5px 16px rgba(0, 0, 0, 0.06);
        }

        .puisi-card .work-info {
            width: 100%;
        }

        .puisi-card .work-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .puisi-card .work-info p {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            line-height: 1.9;
            color: #655861;
            white-space: normal;
        }

        .puisi-card .tag {
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--maroon);
        }

        .puisi-card .genre-tag {
            background: #ffffff;
        }

        .puisi-card .work-author {
            margin-top: 12px;
        }

        .puisi-card .work-stats {
            margin-top: 14px;
        }

        /* KARYA KOSONG */

        .empty {
            width: 100%;
            padding: 35px 15px;
            text-align: center;
            border: 1px dashed #dbc3ce;
            border-radius: 13px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .empty h3 {
            color: var(--text);
            margin: 9px 0;
            font-size: 16px;
        }

        .empty-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 11px 17px;
            border-radius: 9px;
            background: var(--maroon);
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        /* PAGINATION */

        .pagination {
            margin-top: 22px;
            font-size: 12px;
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

        @media (max-width: 1120px) {
            .sidebar {
                width: 195px;
            }

            .page {
                margin-left: 195px;
                padding: 25px 22px;
            }

            .work-image,
            .work-placeholder,
            .work-image-link {
                flex-basis: 150px;
                width: 150px;
            }
        }

        @media (max-width: 760px) {
            .work-card {
                gap: 13px;
            }

            .work-image,
            .work-placeholder,
            .work-image-link {
                flex-basis: 130px;
                width: 130px;
                height: 105px;
            }

            .work-image-link .work-image,
            .work-image-link .work-placeholder {
                height: 105px;
            }
        }

        /* MOBILE SIDEBAR DAN HEADER */

        @media (max-width: 768px) {

            body {
                padding-bottom: 80px;
            }

            .sidebar {
                display: flex;
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 260px;
                max-width: 85%;
                z-index: 40;
                transform: translateX(-100%);
                transition: transform .3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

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

            .page {
                margin-left: 0;
                padding: 0 17px 95px;
            }

            .mobile-header {
                display: flex;
                position: sticky;
                top: 0;
                z-index: 25;
                align-items: center;
                justify-content: space-between;
                height: 62px;
                padding: 0 17px;
                margin: 0 -17px 20px;
                background: white;
                border-bottom: 1px solid var(--border);
            }

            .menu-toggle {
                border: 0;
                background: transparent;
                color: var(--maroon);
                font-size: 21px;
                padding: 7px;
            }

            .mobile-brand {
                font-family: 'Playfair Display', serif;
                color: var(--maroon);
                font-size: 21px;
                font-weight: 700;
            }

            .mobile-header .avatar {
                width: 38px;
                height: 38px;
                flex: 0 0 38px;
                text-decoration: none;
            }

            .page-header {
                margin-bottom: 23px;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .page-header p {
                font-size: 12px;
                line-height: 1.7;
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
        }

        /* HP */

        @media (max-width: 620px) {

            .page {
                padding: 0 12px 95px;
            }

            .mobile-header {
                margin-left: -12px;
                margin-right: -12px;
                padding-left: 12px;
                padding-right: 12px;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .page-header p {
                font-size: 11px;
                line-height: 1.7;
            }

            .filter-list {
                gap: 8px;
            }

            .filter-chip {
                padding: 10px 14px;
                font-size: 11px;
            }

            .section-heading h2 {
                font-size: 18px;
            }

            .work-card {
                gap: 12px;
                padding: 17px 2px;
            }

            .work-info h3 {
                font-size: 16px;
            }

            .work-info p {
                font-size: 11px;
                line-height: 1.5;
            }

            .work-info .tag,
            .work-info .genre-tag {
                font-size: 9px;
                padding: 4px 8px;
            }

            .work-author {
                font-size: 10px;
                margin-top: 8px;
            }

            .work-image,
            .work-placeholder,
            .work-image-link {
                flex-basis: 105px;
                width: 105px;
                height: 95px;
            }

            .work-image-link .work-image,
            .work-image-link .work-placeholder {
                height: 95px;
            }

            .work-placeholder {
                font-size: 25px;
            }

            .work-stats {
                gap: 13px;
                margin-top: 12px;
            }

            .stat-button,
            .stat-link {
                font-size: 11px;
                gap: 5px;
            }

            .stat-button i,
            .stat-link i {
                font-size: 13px;
            }

            .stat-count {
                font-size: 10px;
            }

            .read-more {
                font-size: 10px;
                margin-top: 8px;
            }

            .card-actions {
                gap: 6px;
            }

            .edit-button,
            .delete-button {
                padding: 7px 9px;
                font-size: 10px;
            }

            /* PUISI MOBILE */

            .work-card.puisi-card {
                display: block;
                padding: 15px;
                margin: 10px 0;
                border-radius: 11px;
            }

            .puisi-card .work-info h3 {
                font-size: 18px;
            }

            .puisi-card .work-info p {
                font-size: 12px;
                line-height: 1.8;
                -webkit-line-clamp: 3;
            }

            .puisi-card .work-author {
                font-size: 10px;
                margin-top: 12px;
            }
        }

        @media (min-width: 769px) {
            .overlay {
                display: none !important;
            }

            .mobile-header {
                display: none !important;
            }
        }
    </style>
</head>

<body>

@php
    $me = auth()->user();

    $myName = $me->username ?: ($me->nama ?? 'Pengguna');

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

    <a href="{{ route('karya.draft') }}" class="nav-link">
        <i class="fa-regular fa-file-lines"></i>
        Draft Saya
    </a>

    <a href="{{ route('karya.saya') }}" class="nav-link active">
        <i class="fa-regular fa-folder-open"></i>
        Karya Saya
    </a>

    <div class="create-wrap">

        <button type="button"
                class="create-button"
                id="createButton">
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

            <button type="submit"
                    class="nav-link"
                    style="width:100%;border:0;background:transparent;text-align:left;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Keluar
            </button>
        </form>

    </div>

</aside>

<!-- OVERLAY SIDEBAR -->

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- HALAMAN KARYA SAYA -->

<main class="page">

    <!-- HEADER MOBILE -->

    <div class="mobile-header">

        <button type="button"
                class="menu-toggle"
                onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="mobile-brand">Ruang Karya</div>

        <a href="{{ route('profil.show') }}" class="avatar">
            @if ($fotoProfilTersedia)
                <img src="{{ asset('storage/' . $me->foto_profile) }}"
                     alt="Foto Profil">
            @else
                {{ $myInitial }}
            @endif
        </a>

    </div>

    <header class="page-header">
        <h1>Karya Saya</h1>
        <p>Semua karya yang pernah kamu bagikan di Ruang Karya.</p>
    </header>

    <!-- NOTIFIKASI -->

    @if (session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- FILTER KATEGORI -->

    <div class="filter-list">

        <a href="{{ route('karya.saya') }}"
           class="filter-chip {{ !$kategori ? 'active' : '' }}">
            Explore
        </a>

        @foreach ($kategoris->where('nama_kategori', '!=', 'Catatan Harian') as $item)

            <a href="{{ route('karya.saya', ['kategori' => $item->nama_kategori]) }}"
               class="filter-chip {{ $kategori == $item->nama_kategori ? 'active' : '' }}">
                {{ $item->nama_kategori }}
            </a>

        @endforeach

    </div>

    <!-- JUDUL DAFTAR KARYA -->

    <div class="section-heading">

        <h2>Daftar Karya</h2>

        <span class="work-count">
            {{ method_exists($karyas, 'total') ? $karyas->total() : $karyas->count() }} karya ditemukan
        </span>

    </div>

    <!-- DAFTAR KARYA -->

    <div class="work-grid">

        @forelse ($karyas as $karya)

            @php
                $namaKategori = $karya->nama_kategori ?? 'Tanpa kategori';

                $isPuisi = str_contains(
                    strtolower($namaKategori),
                    'puisi'
                );

                $namaPencipta = $karya->nama_pencipta
                    ?: ($karya->username ?? $myName);

                $namaGenre = $karya->nama_genre ?? null;

                $fileKaryaTersedia = $karya->file_karya
                    && \Illuminate\Support\Facades\Storage::disk('public')
                        ->exists($karya->file_karya);

                $sudahDilike = (int) ($karya->sudah_dilike ?? 0) > 0;
                $sudahDisimpan = (int) ($karya->sudah_disimpan ?? 0) > 0;

                $deskripsiSingkat = \Illuminate\Support\Str::limit(
                    strip_tags($karya->deskripsi ?? ''),
                    150
                );

                $tanggal = $karya->tanggal_upload
                    ? \Carbon\Carbon::parse($karya->tanggal_upload)->translatedFormat('d M Y')
                    : null;
            @endphp

            <article class="work-card {{ $isPuisi ? 'puisi-card' : '' }}">

                <div class="work-info">

                    <!-- KATEGORI DAN GENRE -->

                    <div class="work-tags">

                        <span class="tag">
                            {{ $namaKategori }}
                        </span>

                        @if (!empty($namaGenre))
                            <span class="genre-tag">
                                {{ $namaGenre }}
                            </span>
                        @endif

                    </div>

                    <!-- JUDUL -->

                    <h3>{{ $karya->judul }}</h3>

                    <!-- DESKRIPSI -->

                    <p>{{ $deskripsiSingkat }}</p>

                    <!-- NAMA KREATOR DAN TANGGAL -->

                    <div class="work-author">

                        <i class="fa-regular fa-user"></i>

                        <span>{{ $namaPencipta }}</span>

                        @if ($tanggal)
                            <span>· {{ $tanggal }}</span>
                        @endif

                    </div>

                    <!-- STATISTIK -->

                    <div class="work-stats">

                        <!-- LIKE -->

                        <form action="{{ route('karya.like', $karya->id_karya) }}"
                              method="POST"
                              class="stat-form">

                            @csrf

                            <button type="submit"
                                    class="stat-button {{ $sudahDilike ? 'liked' : '' }}"
                                    title="{{ $sudahDilike ? 'Batal menyukai' : 'Sukai karya' }}">

                                <i class="{{ $sudahDilike
                                    ? 'fa-solid fa-heart'
                                    : 'fa-regular fa-heart' }}"></i>

                                <span class="stat-count">
                                    {{ $karya->likes_count ?? 0 }}
                                </span>

                            </button>
                        </form>

                        <!-- KOMENTAR -->

                        <a href="{{ route('karya.show', $karya->id_karya) }}#komentar"
                           class="stat-link"
                           title="Lihat komentar">

                            <i class="fa-regular fa-comment"></i>

                            <span class="stat-count">
                                {{ $karya->komentar_count ?? 0 }}
                            </span>

                        </a>

                        <!-- FAVORIT -->

                        <form action="{{ route('karya.favorit', $karya->id_karya) }}"
                              method="POST"
                              class="stat-form">

                            @csrf

                            <button type="submit"
                                    class="stat-button {{ $sudahDisimpan ? 'saved' : '' }}"
                                    title="{{ $sudahDisimpan ? 'Hapus dari Library' : 'Simpan ke Library' }}">

                                <i class="{{ $sudahDisimpan
                                    ? 'fa-solid fa-bookmark'
                                    : 'fa-regular fa-bookmark' }}"></i>

                                <span class="stat-count">
                                    {{ $karya->favorits_count ?? 0 }}
                                </span>

                            </button>
                        </form>

                    </div>

                    <!-- BACA SELENGKAPNYA -->

                    <a class="read-more"
                       href="{{ route('karya.show', $karya->id_karya) }}">

                        Baca selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                    <!-- TOMBOL EDIT DAN HAPUS -->

                    <div class="card-actions">

                        <a href="{{ route('karya.edit', $karya->id_karya) }}"
                           class="edit-button">

                            <i class="fa-regular fa-pen-to-square"></i>
                            Edit Karya

                        </a>

                        <form action="{{ route('karya.saya.destroy', $karya->id_karya) }}"
                              method="POST"
                              class="delete-form"
                              onsubmit="return confirm('Yakin ingin menghapus karya ini? Karya yang dihapus tidak dapat dikembalikan.');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-button">
                                <i class="fa-regular fa-trash-can"></i>
                                Hapus Karya
                            </button>

                        </form>

                    </div>

                </div>

                <!-- GAMBAR DI SEBELAH KANAN -->

                @if (!$isPuisi)

                    <a href="{{ route('karya.show', $karya->id_karya) }}"
                       class="work-image-link">

                        @if ($fileKaryaTersedia)

                            <img class="work-image"
                                 src="{{ asset('storage/' . $karya->file_karya) }}"
                                 alt="{{ $karya->judul }}"
                                 loading="lazy">

                        @else

                            <div class="work-placeholder">
                                <i class="fa-regular fa-image"></i>
                            </div>

                        @endif

                    </a>

                @endif

            </article>

        @empty

            <div class="empty">

                <i class="fa-regular fa-images"
                   style="font-size:32px;color:#a85e79;"></i>

                <h3>Belum Ada Karya</h3>

                <p>
                    Kamu belum memiliki karya pada kategori ini.
                    Yuk, mulai buat karya pertamamu!
                </p>

                <a href="{{ route('karya.cerita') }}"
                   class="empty-button">

                    <i class="fa-solid fa-plus"></i>
                    Buat Karya

                </a>

            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->

    @if (method_exists($karyas, 'links'))
        <div class="pagination">
            {{ $karyas->links() }}
        </div>
    @endif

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

    /* TUTUP SIDEBAR SETELAH MEMILIH MENU */

    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });

    /* TUTUP SIDEBAR SAAT LAYAR DIPERBESAR */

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
    }

    /* TUTUP DROPDOWN KETIKA KLIK DI LUAR */

    document.addEventListener('click', function(event) {

        if (
            createButton &&
            createMenu &&
            !createButton.contains(event.target) &&
            !createMenu.contains(event.target)
        ) {
            createMenu.classList.remove('show');
            createButton.setAttribute('aria-expanded', 'false');
        }

        if (
            mobileButton &&
            mobileMenu &&
            !mobileButton.contains(event.target) &&
            !mobileMenu.contains(event.target)
        ) {
            mobileMenu.classList.remove('show');
            mobileButton.setAttribute('aria-expanded', 'false');
        }

    });
</script>

</body>
</html>