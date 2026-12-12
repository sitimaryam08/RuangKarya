<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --maroon: #8e1c1c;
            --maroon-dark: #893a3a;
            --pink: #fff0f0;
            --pink-soft: #fff8f8;
            --background: #fcfafb;
            --white: #ffffff;
            --text: #30252b;
            --muted: #8b7e85;
            --border: #eee6e9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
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

        button, select {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        button {
            cursor: pointer;
        }

        /* =================================
           SIDEBAR
        ================================= */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            padding: 26px 17px;
            background: white;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 40;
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
            font-weight: 500;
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

        .create-menu.show {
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
            transition: .2s;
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
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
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

        /* =================================
           HALAMAN DASHBOARD
        ================================= */

        .main {
            margin-left: 260px;
            padding: 25px 28px 60px;
            min-height: 100vh;
            max-width: none;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: var(--maroon);
        }

        .topbar p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        .date-label {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 16px;
            font-size: 12px;
            color: #777;
            white-space: nowrap;
        }

        /* WELCOME */

        .welcome {
            background: linear-gradient(115deg, #791717, #a63b3b);
            color: white;
            border-radius: 20px;
            padding: 27px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            overflow: hidden;
            position: relative;
        }

        .welcome::after {
            content: "✦";
            position: absolute;
            right: 35px;
            top: -35px;
            font-size: 150px;
            color: rgba(255,255,255,.08);
        }

        .welcome h2 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .welcome p {
            font-size: 13px;
            color: #f8dddd;
            line-height: 1.7;
            max-width: 560px;
            position: relative;
            z-index: 1;
        }

        .welcome a {
            background: white;
            color: var(--maroon);
            padding: 12px 17px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            position: relative;
            z-index: 2;
        }

        .welcome a:hover {
            background: var(--pink);
        }

        /* SECTION HEADING */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin: 30px 0 16px;
        }

        .section-heading h3 {
            font-size: 16px;
            font-weight: 800;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .year-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .year-form select {
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 9px 12px;
            background: white;
            color: var(--text);
            outline: none;
            font-size: 12px;
        }

        /* STATISTIK */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 19px;
            min-width: 0;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(80, 20, 20, .06);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--pink);
            color: var(--maroon);
            font-size: 18px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            color: var(--text);
            margin-top: 5px;
        }

        .stat-note {
            font-size: 10px;
            color: #aaa;
            margin-top: 5px;
        }

        /* PANEL DAN GRAFIK */

        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
            margin-top: 20px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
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
            font-weight: 800;
        }

        .panel-header p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .chart-container {
            height: 260px;
            position: relative;
        }

        /* KATEGORI */

        .category-layout {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .category-chart {
            width: 55%;
            height: 220px;
            position: relative;
        }

        .category-list {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 13px;
            min-width: 0;
        }

        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: 11px;
        }

        .category-name {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
        }

        .category-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--maroon);
            flex-shrink: 0;
        }

        .category-name span:last-child {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .category-count {
            font-weight: 800;
            color: var(--maroon);
        }

        /* KARYA */

        .popular-list,
        .recent-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .work-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            border: 1px solid #f3eded;
            border-radius: 12px;
            transition: .2s;
            min-width: 0;
        }

        .work-item:hover {
            background: var(--pink-soft);
            border-color: #ead4d4;
        }

        .work-number {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--pink);
            color: var(--maroon);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 800;
            font-size: 12px;
            flex-shrink: 0;
        }

        .work-info {
            flex: 1;
            min-width: 0;
        }

        .work-info h4 {
            font-size: 12px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            margin-bottom: 5px;
        }

        .work-info p {
            font-size: 10px;
            color: var(--muted);
        }

        .work-engagement {
            font-size: 11px;
            font-weight: 700;
            color: var(--maroon);
            white-space: nowrap;
        }

        .recent-date {
            font-size: 10px;
            color: var(--muted);
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .empty-icon {
            font-size: 30px;
            margin-bottom: 10px;
            color: #c98f8f;
        }

        /* BAGIAN BAWAH */

        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 20px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 13px;
            font-size: 12px;
        }

        .progress-info strong {
            color: var(--maroon);
        }

        .progress-track {
            width: 100%;
            height: 9px;
            background: #f5eeee;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #8e1c1c, #cf7777);
            border-radius: 20px;
        }

        .interaction-breakdown {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .interaction-box {
            background: var(--pink-soft);
            padding: 14px 10px;
            border-radius: 12px;
            text-align: center;
        }

        .interaction-box span {
            display: block;
            font-size: 18px;
            margin-bottom: 5px;
            color: var(--maroon);
        }

        .interaction-box strong {
            display: block;
            font-size: 17px;
            color: var(--maroon);
        }

        .interaction-box small {
            color: var(--muted);
            font-size: 10px;
        }

        .footer {
            text-align: center;
            color: #aaa;
            font-size: 11px;
            margin-top: 35px;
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

        .mobile-create-menu.show {
            display: block;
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

            .main {
                margin-left: 195px;
                padding: 22px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE SEPERTI HALAMAN JELAJAHI */

        @media (max-width: 768px) {

            body {
                padding-bottom: 80px;
            }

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

            .main {
                margin-left: 0;
                padding: 0 0 85px;
                min-height: 100vh;
            }

            .mobile-header {
                display: flex;
                position: sticky;
                top: 0;
                z-index: 25;
                height: 62px;
                align-items: center;
                justify-content: space-between;
                padding: 0 17px;
                margin: 0 0 15px;
                background: white;
                border-bottom: 1px solid var(--border);
            }

            .mobile-header .avatar {
                flex: 0 0 38px;
            }

            .mobile-header .menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
            }

            .topbar {
                display: none;
            }

            /* KONTEN MOBILE */

            .welcome,
            .section-heading,
            .stats-grid,
            .content-grid,
            .bottom-grid,
            .footer {
                margin-left: 17px;
                margin-right: 17px;
            }

            .welcome {
                padding: 23px 20px;
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }

            .welcome h2 {
                font-size: 22px;
            }

            .welcome p {
                font-size: 12px;
            }

            .welcome a {
                font-size: 11px;
            }

            .section-heading {
                align-items: flex-start;
                margin-top: 25px;
                margin-bottom: 15px;
            }

            .section-heading h3 {
                font-size: 15px;
            }

            .section-heading p {
                font-size: 10px;
            }

            .year-form select {
                padding: 8px;
                font-size: 11px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-number {
                font-size: 23px;
            }

            .stat-note {
                font-size: 9px;
                line-height: 1.5;
            }

            .stat-icon {
                width: 34px;
                height: 34px;
                font-size: 15px;
            }

            .content-grid,
            .bottom-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .panel {
                padding: 16px;
            }

            .panel-header h3 {
                font-size: 13px;
            }

            .panel-header p {
                font-size: 10px;
            }

            .chart-container {
                height: 220px;
            }

            .category-layout {
                flex-direction: column;
            }

            .category-chart {
                width: 100%;
                height: 190px;
            }

            .category-list {
                width: 100%;
            }

            .work-item {
                gap: 9px;
                padding: 10px;
            }

            .work-info h4 {
                font-size: 11px;
            }

            .work-info p {
                font-size: 9px;
            }

            .work-engagement {
                font-size: 10px;
            }

            .recent-date {
                font-size: 9px;
            }

            .interaction-breakdown {
                gap: 7px;
            }

            .interaction-box {
                padding: 12px 5px;
            }

            .interaction-box strong {
                font-size: 15px;
            }

            .interaction-box small {
                font-size: 9px;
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

            .footer {
                font-size: 10px;
                padding-bottom: 10px;
            }
        }

        @media (max-width: 480px) {

            .welcome,
            .section-heading,
            .stats-grid,
            .content-grid,
            .bottom-grid,
            .footer {
                margin-left: 12px;
                margin-right: 12px;
            }

            .mobile-header {
                padding: 0 12px;
            }

            .welcome {
                padding: 20px 17px;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-number {
                font-size: 21px;
            }

            .panel {
                padding: 14px;
            }

            .work-engagement {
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
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($me->foto_profile);

    $warnaKategori = [
        '#8e1c1c',
        '#d27b7b',
        '#e6aaaa',
        '#b85b5b',
        '#f0caca',
        '#9d3434',
        '#c98f8f',
        '#6f1717'
    ];

    $jumlahKategori = $dataKategori->count();
    $jumlahTahun = (int) $karyaTahunIni;
@endphp

<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">

    <a href="{{ route('home') }}" class="brand">
        Ruang Karya
        <small>Galeri Digital cerita</small>
    </a>

    <div class="nav-title">MENU</div>

    <a href="{{ route('home') }}" class="nav-link">
        <i class="fa-solid fa-house"></i>
        Beranda
    </a>

    <a href="{{ route('dashboard') }}" class="nav-link active">
        <i class="fa-solid fa-chart-line"></i>
        Dashboard
    </a>

    <a href="{{ route('aktivitas') }}" class="nav-link">
        <i class="fa-solid fa-clock-rotate-left"></i>
        Aktivitas
    </a>

    <a href="{{ route('home') }}#pencarian" class="nav-link">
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

        <a href="{{ route('profil.show') }}" class="user-mini"
           title="Lihat Profil">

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

            <button type="submit"
                class="nav-link"
                style="width:100%;border:0;background:transparent;cursor:pointer;text-align:left;">

                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Keluar

            </button>
        </form>

    </div>

</aside>

<!-- OVERLAY MOBILE -->

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- KONTEN DASHBOARD -->

<main class="main">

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
                <img src="{{ asset('storage/' . $me->foto_profile) }}"
                     alt="Foto Profil">
            @else
                {{ $myInitial }}
            @endif

        </a>

    </div>

    <!-- TOPBAR DESKTOP -->

    <div class="topbar">

        <div>
            <h1>Dashboard Kreator</h1>
            <p>Pantau perkembangan dan interaksi karya-karyamu.</p>
        </div>

        <div class="date-label">
            <i class="fa-regular fa-clock"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>

    </div>

    <!-- WELCOME -->

    <section class="welcome">

        <div>
            <h2>Halo, {{ $myName }}</h2>

            <p>
                Setiap karya punya cerita dan perjalanan masing-masing.
                Terus berkarya, bagikan ide, dan lihat bagaimana karyamu
                berkembang bersama komunitas Ruang Karya.
            </p>
        </div>

        <a href="{{ route('karya.saya') }}">
            Lihat Karya Saya ↗
        </a>

    </section>

    <!-- RINGKASAN AKUN -->

    <div class="section-heading">

        <div>
            <h3>Ringkasan Akun</h3>
            <p>Statistik keseluruhan aktivitas karyamu</p>
        </div>

    </div>

    <section class="stats-grid">

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Karya</span>
                <div class="stat-icon">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalKarya) }}
            </div>

            <div class="stat-note">
                Karya yang sudah kamu buat
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Disukai</span>
                <div class="stat-icon">
                    <i class="fa-regular fa-heart"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalLike) }}
            </div>

            <div class="stat-note">
                Like yang diterima semua karya
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Komentar</span>
                <div class="stat-icon">
                    <i class="fa-regular fa-comment"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalKomentar) }}
            </div>

            <div class="stat-note">
                Komentar dari pengguna lain
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Disimpan</span>
                <div class="stat-icon">
                    <i class="fa-regular fa-bookmark"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalFavorit) }}
            </div>

            <div class="stat-note">
                Karyamu yang disimpan pengguna lain
            </div>

        </div>

    </section>

    <!-- PERKEMBANGAN KARYA -->

    <div class="section-heading">

        <div>
            <h3>Perkembangan Karya</h3>
            <p>Lihat jumlah karya yang kamu unggah setiap bulan.</p>
        </div>

        <form action="{{ route('dashboard') }}" method="GET" class="year-form">

            <select name="tahun" onchange="this.form.submit()">

                @for($i = now()->year; $i >= now()->year - 5; $i--)

                    <option value="{{ $i }}"
                        {{ (int) $tahun === $i ? 'selected' : '' }}>
                        {{ $i }}
                    </option>

                @endfor

            </select>

        </form>

    </div>

    <section class="stats-grid">

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Karya Tahun {{ $tahun }}</span>
                <div class="stat-icon">
                    <i class="fa-solid fa-chart-column"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($karyaTahunIni) }}
            </div>

            <div class="stat-note">
                Total unggahan pada tahun terpilih
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Interaksi</span>
                <div class="stat-icon">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalInteraksi) }}
            </div>

            <div class="stat-note">
                Gabungan like, komentar, dan simpan
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Kategori Karya</span>
                <div class="stat-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($jumlahKategori) }}
            </div>

            <div class="stat-note">
                Kategori yang pernah digunakan
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Rata-rata Interaksi</span>
                <div class="stat-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ $totalKarya > 0 ? number_format($totalInteraksi / $totalKarya, 1) : '0' }}
            </div>

            <div class="stat-note">
                Interaksi rata-rata per karya
            </div>

        </div>

    </section>

    <!-- GRAFIK DAN KATEGORI -->

    <section class="content-grid">

        <div class="panel">

            <div class="panel-header">
                <div>
                    <h3>Grafik Unggahan Bulanan</h3>
                    <p>Jumlah karya yang diunggah selama {{ $tahun }}</p>
                </div>
            </div>

            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>

        </div>

        <div class="panel">

            <div class="panel-header">
                <div>
                    <h3>Kategori Karya</h3>
                    <p>Distribusi karya berdasarkan kategori</p>
                </div>
            </div>

            @if($jumlahKategori > 0)

                <div class="category-layout">

                    <div class="category-chart">
                        <canvas id="categoryChart"></canvas>
                    </div>

                    <div class="category-list">

                        @foreach($dataKategori as $index => $kategori)

                            <div class="category-item">

                                <div class="category-name">

                                    <span class="category-dot"
                                        style="background: {{ $warnaKategori[$index % count($warnaKategori)] }}">
                                    </span>

                                    <span>
                                        {{ $kategori->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                    </span>

                                </div>

                                <span class="category-count">
                                    {{ $kategori->total }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    Belum ada karya untuk ditampilkan dalam kategori.
                </div>

            @endif

        </div>

    </section>

    <!-- KARYA TERPOPULER DAN TERBARU -->

    <section class="bottom-grid">

        <div class="panel">

            <div class="panel-header">
                <div>
                    <h3>Karya Terpopuler</h3>
                    <p>Karya dengan interaksi terbanyak</p>
                </div>
            </div>

            @if($karyaTerpopuler->count() > 0)

                <div class="popular-list">

                    @foreach($karyaTerpopuler as $index => $karya)

                        <a href="{{ route('karya.show', $karya->id_karya) }}"
                           class="work-item">

                            <div class="work-number">
                                {{ $index + 1 }}
                            </div>

                            <div class="work-info">

                                <h4>{{ $karya->judul }}</h4>

                                <p>
                                    {{ $karya->likes_count }} suka ·
                                    {{ $karya->komentar_count }} komentar ·
                                    {{ $karya->favorits_count }} simpan
                                </p>

                            </div>

                            <div class="work-engagement">

                                {{ $karya->likes_count + $karya->komentar_count + $karya->favorits_count }}

                                <small> interaksi</small>

                            </div>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    Belum ada karya yang bisa ditampilkan.

                </div>

            @endif

        </div>

        <div class="panel">

            <div class="panel-header">
                <div>
                    <h3>Karya Terbaru</h3>
                    <p>Lima karya terakhir yang kamu unggah</p>
                </div>
            </div>

            @if($karyaTerbaru->count() > 0)

                <div class="recent-list">

                    @foreach($karyaTerbaru as $karya)

                        <a href="{{ route('karya.show', $karya->id_karya) }}"
                           class="work-item">

                            <div class="work-number">
                                <i class="fa-solid fa-pen"></i>
                            </div>

                            <div class="work-info">

                                <h4>{{ $karya->judul }}</h4>

                                <p>
                                    {{ $karya->kategori->nama_kategori ?? 'Karya' }}
                                </p>

                            </div>

                            <div class="recent-date">

                                {{ $karya->tanggal_upload
                                    ? \Carbon\Carbon::parse($karya->tanggal_upload)->format('d M Y')
                                    : '-' }}

                            </div>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </div>

                    Kamu belum mengunggah karya.
                    <br>
                    Yuk, mulai buat karya pertamamu!

                </div>

            @endif

        </div>

    </section>

    <!-- PERKEMBANGAN DAN INTERAKSI -->

    <section class="bottom-grid">

        <div class="panel">

            <div class="panel-header">
                <div>
                    <h3>Perkembangan 7 Hari Terakhir</h3>
                    <p>Jumlah karya yang kamu unggah setiap hari</p>
                </div>
            </div>

            <div class="chart-container">
                <canvas id="weeklyChart"></canvas>
            </div>

        </div>

        <div class="panel">

            <div class="panel-header">
                <div>
                    <h3>Interaksi Akun</h3>
                    <p>Rincian respons pengguna terhadap karyamu</p>
                </div>
            </div>

            <div class="interaction-breakdown">

                <div class="interaction-box">
                    <span>
                        <i class="fa-regular fa-heart"></i>
                    </span>

                    <strong>{{ number_format($totalLike) }}</strong>
                    <small>Disukai</small>
                </div>

                <div class="interaction-box">
                    <span>
                        <i class="fa-regular fa-comment"></i>
                    </span>

                    <strong>{{ number_format($totalKomentar) }}</strong>
                    <small>Dikomentari</small>
                </div>

                <div class="interaction-box">
                    <span>
                        <i class="fa-regular fa-bookmark"></i>
                    </span>

                    <strong>{{ number_format($totalFavorit) }}</strong>
                    <small>Disimpan</small>
                </div>

            </div>

            <div style="margin-top:25px;">

                <div class="progress-info">
                    <span>Total interaksi akun</span>

                    <strong>
                        {{ number_format($totalInteraksi) }}
                    </strong>
                </div>

                <div class="progress-track">

                    <div class="progress-fill"
                        style="width: {{ $totalInteraksi > 0 ? 100 : 0 }}%">
                    </div>

                </div>

                <p style="font-size:11px;color:#999;line-height:1.7;">

                    Terus bagikan karya dan bangun interaksi dengan pengguna
                    lain untuk mengembangkan akunmu.

                </p>

            </div>

        </div>

    </section>

    <div class="footer">
        © {{ now()->year }} Ruang Karya. Tempat setiap ide menemukan ruangnya.
    </div>

</main>

<!-- NAVIGASI MOBILE -->

<nav class="mobile-bottom">

    <a href="{{ route('home') }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('home') }}#karya-terbaru">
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

    <a href="{{ route('aktivitas') }}">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Aktivitas</span>
    </a>

    <a href="{{ route('library') }}">
        <i class="fa-solid fa-book-open"></i>
        <span>Library</span>
    </a>

</nav>

<!-- JAVASCRIPT -->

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

    const mobileCreateButton = document.getElementById('mobileCreateButton');
    const mobileCreateMenu = document.getElementById('mobileCreateMenu');

    if (mobileCreateButton && mobileCreateMenu) {

        mobileCreateButton.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const isOpen = mobileCreateMenu.classList.toggle('show');

            mobileCreateButton.setAttribute('aria-expanded', isOpen);

        });

        document.addEventListener('click', function (event) {

            if (
                !mobileCreateMenu.contains(event.target) &&
                !mobileCreateButton.contains(event.target)
            ) {

                mobileCreateMenu.classList.remove('show');

                mobileCreateButton.setAttribute('aria-expanded', 'false');

            }

        });

    }


    /* WARNA GRAFIK */

    const maroon = '#8e1c1c';


    /* GRAFIK UNGGAHAN BULANAN */

    const monthlyCanvas = document.getElementById('monthlyChart');

    new Chart(monthlyCanvas, {

        type: 'bar',

        data: {

            labels: [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
            ],

            datasets: [{

                label: 'Jumlah Karya',

                data: @json($grafikBulanan),

                backgroundColor: '#c77b7b',

                hoverBackgroundColor: maroon,

                borderRadius: 7,

                maxBarThickness: 28

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {
                            return context.raw + ' karya';
                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    grid: {
                        color: '#f3eeee'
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


    /* GRAFIK KATEGORI */

    @if($jumlahKategori > 0)

        new Chart(document.getElementById('categoryChart'), {

            type: 'doughnut',

            data: {

                labels: @json($dataKategori->map(fn($item) => $item->kategori->nama_kategori ?? 'Tanpa Kategori')->values()),

                datasets: [{

                    data: @json($dataKategori->pluck('total')->values()),

                    backgroundColor: @json($dataKategori->map(fn($item, $index) => $warnaKategori[$index % count($warnaKategori)])->values()),

                    borderWidth: 3,

                    borderColor: '#ffffff',

                    hoverOffset: 5

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: '68%',

                plugins: {

                    legend: {
                        display: false
                    }

                }

            }

        });

    @endif


    /* GRAFIK PERKEMBANGAN 7 HARI */

    new Chart(document.getElementById('weeklyChart'), {

        type: 'line',

        data: {

            labels: @json($labelsGrafik),

            datasets: [{

                label: 'Karya',

                data: @json($dataKarya),

                borderColor: maroon,

                backgroundColor: 'rgba(142, 28, 28, 0.10)',

                fill: true,

                tension: 0.35,

                pointBackgroundColor: maroon,

                pointRadius: 4,

                pointHoverRadius: 6

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {
                            return context.raw + ' karya';
                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    grid: {
                        color: '#f3eeee'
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

</script>

</body>
</html>s