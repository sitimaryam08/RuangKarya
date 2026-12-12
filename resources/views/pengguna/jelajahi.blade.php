
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Karya | Jelajahi</title>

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

        /* HEADER MOBILE */
        .mobile-header {
            display: none;
        }

        /* SEARCH */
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
            margin-right: 0;
            transform: translate(-150px);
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

        /* KONTEN */
        .columns {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 265px;
            align-items: start;
            gap: 25px;
        }

        .main-feed {
            min-width: 0;
        }

        /* GENRE */
        .genre-section {
            margin-bottom: 28px;
        }

        .genre-list {
            display: flex;
            align-items: center;
            gap: 10px;
            overflow-x: auto;
            white-space: nowrap;
            padding: 5px 0 12px;
            scrollbar-width: none;
        }

        .genre-list::-webkit-scrollbar {
            display: none;
        }

        .genre-chip {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            padding: 12px 18px;
            border: 0;
            border-radius: 12px;
            background: #f0edef;
            color: #655861;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .genre-chip:hover,
        .genre-chip.active {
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

        .section-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* KREATOR */
        .creator-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .creator-result {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            min-width: 0;
        }

        .creator-result:hover {
            border-color: #dfc5cf;
        }

        .creator-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            overflow: hidden;
            background: var(--pink);
            color: var(--maroon);
            border-radius: 50%;
            font-size: 15px;
            font-weight: 700;
        }

        .creator-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .creator-info {
            flex: 1;
            min-width: 0;
        }

        .creator-info strong {
            display: block;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .creator-info small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .creator-profile-link {
            color: var(--maroon);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* KARTU KARYA */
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
            font-size: 19px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .work-info p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .work-tag {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #f9e9ed;
            color: var(--maroon);
            font-size: 10px;
            font-weight: 600;
            margin: 0 5px 9px 0;
        }

        .work-author {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: #6c5c65;
            margin-top: 12px;
        }

        .read-more {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--maroon);
            font-weight: 700;
            font-size: 11px;
            margin-top: 13px;
        }

        .read-more:hover {
            color: var(--maroon-dark);
        }

        .work-image {
            display: block;
            flex: 0 0 160px;
            width: 160px;
            height: 125px;
            object-fit: cover;
            border-radius: 7px;
            order: 2;
        }

        .work-image-link {
            display: block;
            flex: 0 0 160px;
            order: 2;
        }

        .work-image-link .work-image {
            width: 100%;
            height: 125px;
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
            box-shadow: 0 3px 12px rgba(48, 37, 43, 0.04);
        }

        .work-card.puisi-card:first-child {
            padding-top: 18px;
        }

        .puisi-card:hover {
            background: #fffdfd;
            border-color: #e5d5d9;
        }

        .puisi-card .work-info {
            width: 100%;
        }

        .puisi-card .work-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .puisi-card .work-info p {
            color: #75666d;
            font-family: 'Georgia', serif;
            font-size: 13px;
            line-height: 1.9;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .puisi-card .work-tag {
            background: #ffffff;
            border: 1px solid #eadde0;
            color: var(--maroon);
        }

        .puisi-card .work-author {
            margin-top: 15px;
        }

        .puisi-card .work-image-link {
            display: none;
        }

        .puisi-card .read-more {
            margin-top: 14px;
        }

        /* LIKE, KOMENTAR, SIMPAN */
        .work-stats {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 14px;
        }

        .stat-form {
            display: inline-flex;
            margin: 0;
        }

        .stat-button,
        .stat-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0;
            border: none;
            background: transparent;
            color: #8b7e85;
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
        .stat-button.saved,
        .stat-button.liked i,
        .stat-button.saved i {
            color: var(--maroon);
        }

        .stat-count {
            font-size: 11px;
            color: inherit;
        }

        /* KOSONG */
        .empty {
            grid-column: 1 / -1;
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

        /* PANEL KANAN */
        .right-panel {
            min-width: 0;
        }

        .right-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 17px;
            margin-bottom: 18px;
        }

        .right-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 20px;
        }

        .right-heading h3 {
            font-size: 15px;
        }

        .right-heading span {
            color: var(--muted);
            font-size: 10px;
        }

        .recommendation {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .recommendation:last-child {
            margin-bottom: 0;
        }

        .recommendation-link {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
        }

        .recommendation-info {
            min-width: 0;
        }

        .recommendation-info strong {
            display: block;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .recommendation-info small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .empty-recommendation {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .quote {
            background: var(--pink);
            border-color: transparent;
        }

        .quote-mark {
            color: #b67891;
            font-family: Georgia, serif;
            font-size: 33px;
            line-height: 1;
        }

        .quote p {
            margin: 8px 0 12px;
            color: #78465a;
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            line-height: 1.7;
        }

        .quote small {
            color: #8b6575;
            font-size: 10px;
        }

        .right-cta {
            background: var(--maroon);
            color: white;
            border-color: transparent;
        }

        .right-cta h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .right-cta p {
            color: #f4dfe7;
            font-size: 12px;
            line-height: 1.7;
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

        /* TABLET */
        @media (max-width: 1120px) {
            .sidebar {
                width: 195px;
            }

            .page {
                margin-left: 195px;
                padding: 22px;
            }

            .columns {
                grid-template-columns: minmax(0, 1fr) 235px;
                gap: 16px;
            }
        }

        @media (max-width: 850px) {
            .columns {
                grid-template-columns: 1fr;
            }

            .right-panel {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .right-card {
                margin: 0;
            }
        }

        /* MOBILE HEADER DAN SIDEBAR */
        @media (max-width: 768px) {
            .sidebar {
                width: 260px;
                transform: translateX(-100%);
                transition: transform .3s ease;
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
                background: #fff;
                border-bottom: 1px solid var(--border);
                position: sticky;
                top: 0;
                z-index: 25;
            }

            .menu-toggle {
                border: none;
                background: none;
                color: var(--maroon);
                font-size: 20px;
                cursor: pointer;
                width: 35px;
                text-align: left;
            }

            .mobile-brand {
                font-family: 'Playfair Display', serif;
                font-size: 20px;
                font-weight: 700;
                color: var(--maroon);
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
                margin-bottom: 20px;
            }

            .topbar-search {
                width: 100%;
                max-width: 100%;
                flex: none;
                margin: 0 auto;
                transform: none;
            }

            .topbar-search form {
                width: 100%;
                padding: 10px 12px;
            }

            .right-panel {
                grid-template-columns: 1fr;
            }

            .creator-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .work-card {
                gap: 12px;
                padding: 17px 2px;
            }

            .work-info h3 {
                font-size: 15px;
            }

            .work-info p {
                font-size: 10px;
                line-height: 1.5;
            }

            .work-image-link {
                flex-basis: 105px;
                width: 105px;
            }

            .work-image-link .work-image {
                height: 95px;
            }

            .work-info .work-tag {
                font-size: 9px;
                padding: 4px 8px;
                margin-bottom: 6px;
            }

            .work-author {
                font-size: 10px;
                margin-top: 8px;
            }

            .read-more {
                font-size: 10px;
                margin-top: 8px;
            }

            .work-stats {
                gap: 15px;
                margin-top: 11px;
            }

            .stat-button,
            .stat-link {
                font-size: 10px;
                gap: 5px;
            }

            .stat-button i,
            .stat-link i {
                font-size: 13px;
            }

            .work-card.puisi-card {
                display: block;
                padding: 15px;
                margin: 10px 0;
                border-radius: 11px;
            }

            .puisi-card .work-info h3 {
                font-size: 18px;
                margin-bottom: 8px;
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

            .creator-result {
                padding: 10px;
                gap: 8px;
                flex-wrap: wrap;
            }

            .creator-profile-link {
                margin-left: 50px;
            }

            .section-heading h2 {
                font-size: 18px;
            }

            .genre-section {
                width: 100%;
            }

            .genre-list {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-wrap: wrap;
                overflow-x: visible;
                white-space: normal;
                gap: 10px;
                width: 100%;
            }

            .genre-chip {
                flex-shrink: 0;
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

            .topbar {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
            }

            .topbar-search {
                width: 100%;
                max-width: 100%;
            }

            .topbar-search form {
                width: 100%;
            }

            .right-panel {
                grid-template-columns: 1fr;
            }

            .creator-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .work-card {
                gap: 12px;
                padding: 17px 2px;
            }

            .work-image-link {
                flex-basis: 105px;
                width: 105px;
            }

            .work-image-link .work-image {
                height: 95px;
            }

            .work-card.puisi-card {
                display: block;
                padding: 15px;
                margin: 10px 0;
                border-radius: 11px;
            }

            .creator-result {
                padding: 10px;
                gap: 8px;
                flex-wrap: wrap;
            }

            .creator-profile-link {
                margin-left: 50px;
            }

            .section-heading h2 {
                font-size: 18px;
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

    <a href="{{ route('jelajahi') }}" class="nav-link active">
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

<!-- OVERLAY SIDEBAR -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- HALAMAN UTAMA -->
<main class="page">

    <!-- HEADER MOBILE -->
    <header class="mobile-header">

        <button type="button" class="menu-toggle" onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="mobile-brand">Ruang Karya</div>

        <a href="{{ route('profil.show') }}" class="avatar">
            @if ($fotoProfilTersedia)
                <img src="{{ asset('storage/' . $me->foto_profile) }}" alt="Foto profil">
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
                           id="searchKarya"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari karya atau kreator...">

                    @if(request('kategori'))
                        <input type="hidden"
                               name="kategori"
                               value="{{ request('kategori') }}">
                    @endif

                    <button type="submit" aria-label="Cari">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </header>

        <div class="columns">

            <section class="main-feed">

                <!-- KATEGORI -->
                <section class="genre-section" id="genre">
                    <div class="genre-list">

                        <a href="{{ route('jelajahi', ['q' => request('q')]) }}"
                           class="genre-chip {{ !request('kategori') || request('kategori') == 'Semua' ? 'active' : '' }}">
                            Explore
                        </a>

                        @foreach ($kategoris->where('nama_kategori', '!=', 'Catatan Harian') as $itemKategori)
                            <a href="{{ route('jelajahi', [
                                'kategori' => $itemKategori->nama_kategori,
                                'q' => request('q')
                            ]) }}"
                            class="genre-chip {{ request('kategori') == $itemKategori->nama_kategori ? 'active' : '' }}">
                                {{ $itemKategori->nama_kategori }}
                            </a>
                        @endforeach

                    </div>
                </section>

                <!-- HASIL KREATOR -->
                @if(request('q'))
                    <div class="section-heading">
                        <div>
                            <h2>Kreator</h2>
                            <p>Hasil pencarian kreator untuk "{{ request('q') }}"</p>
                        </div>
                    </div>

                    @if($hasilKreator->count())
                        <div class="creator-grid">
                            @foreach($hasilKreator as $kreator)
                                @php
                                    $namaKreator = $kreator->username ?: $kreator->nama;

                                    $inisialKreator = strtoupper(
                                        substr($kreator->nama ?: 'K', 0, 1)
                                    );

                                    $fotoKreatorTersedia = $kreator->foto_profile
                                        && $kreator->foto_profile !== 'default.png'
                                        && \Illuminate\Support\Facades\Storage::disk('public')
                                            ->exists($kreator->foto_profile);
                                @endphp

                                <div class="creator-result">
                                    <div class="creator-avatar">
                                        @if($fotoKreatorTersedia)
                                            <img src="{{ asset('storage/' . $kreator->foto_profile) }}"
                                                 alt="Foto {{ $namaKreator }}">
                                        @else
                                            {{ $inisialKreator }}
                                        @endif
                                    </div>

                                    <div class="creator-info">
                                        <strong>{{ $namaKreator }}</strong>
                                        <small>Kreator Ruang Karya</small>
                                    </div>

                                    <a href="{{ route('profil.user', $kreator->id_pengguna) }}"
                                       class="creator-profile-link">
                                        Lihat Profil
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty">
                            <i class="fa-solid fa-user-slash"
                               style="font-size:28px;color:#a85e79;"></i>
                            <h3>Kreator tidak ditemukan.</h3>
                            <p>Coba gunakan nama atau username lainnya.</p>
                        </div>
                    @endif
                @endif

                <!-- KARYA TERSEDIA -->
                <div class="section-heading">
                    <div>
                        <h2>
                            {{ request('kategori') ? 'Karya ' . request('kategori') : 'Karya Tersedia' }}
                        </h2>
                        <p>{{ $karyas->total() }} karya ditemukan</p>
                    </div>
                </div>

                <div class="work-grid">
                    @forelse ($karyas as $karya)
                        @php
                            $namaKategori = $karya->nama_kategori ?? 'Tanpa kategori';

                            $namaGenre = $karya->nama_genre ?? null;

                            $isPuisi = str_contains(
                                strtolower($namaKategori),
                                'puisi'
                            );

                            $namaPencipta = $karya->username
                                ?? $karya->nama
                                ?? $karya->nama_pencipta
                                ?? 'Kreator';

                            $fileKaryaTersedia = $karya->file_karya
                                && \Illuminate\Support\Facades\Storage::disk('public')
                                    ->exists($karya->file_karya);

                            $sudahDilike = (int) ($karya->sudah_dilike ?? 0) > 0;
                            $sudahDisimpan = (int) ($karya->sudah_disimpan ?? 0) > 0;

                            $deskripsiSingkat = \Illuminate\Support\Str::limit(
                                strip_tags($karya->deskripsi ?? ''),
                                150
                            );
                        @endphp

                        <article class="work-card {{ $isPuisi ? 'puisi-card' : '' }}">

                            <div class="work-info">

                                <span class="work-tag">
                                    {{ $namaKategori }}
                                </span>

                                @if($namaGenre)
                                    <span class="work-tag">
                                        {{ $namaGenre }}
                                    </span>
                                @endif

                                <h3>{{ $karya->judul }}</h3>

                                <p>{{ $deskripsiSingkat }}</p>

                                <div class="work-author">
                                    <i class="fa-regular fa-user"></i>
                                    {{ $namaPencipta }}
                                </div>

                                <!-- LIKE, KOMENTAR, SIMPAN -->
                                <div class="work-stats">

                                    <form action="{{ route('karya.like', $karya->id_karya) }}"
                                          method="POST"
                                          class="stat-form">
                                        @csrf

                                        <button type="submit"
                                                class="stat-button {{ $sudahDilike ? 'liked' : '' }}"
                                                aria-label="Sukai karya">
                                            <i class="{{ $sudahDilike ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>

                                            <span class="stat-count">
                                                {{ $karya->likes_count ?? 0 }}
                                            </span>
                                        </button>
                                    </form>

                                    <a href="{{ route('karya.show', $karya->id_karya) }}#komentar"
                                       class="stat-link">
                                        <i class="fa-regular fa-comment"></i>

                                        <span class="stat-count">
                                            {{ $karya->komentar_count ?? 0 }}
                                        </span>
                                    </a>

                                    <form action="{{ route('karya.favorit', $karya->id_karya) }}"
                                          method="POST"
                                          class="stat-form">
                                        @csrf

                                        <button type="submit"
                                                class="stat-button {{ $sudahDisimpan ? 'saved' : '' }}"
                                                aria-label="Simpan karya">
                                            <i class="{{ $sudahDisimpan ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>

                                            <span class="stat-count">
                                                {{ $karya->favorits_count ?? 0 }}
                                            </span>
                                        </button>
                                    </form>

                                </div>

                                <a class="read-more"
                                   href="{{ route('karya.show', $karya->id_karya) }}">
                                    Baca selengkapnya
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>

                            @if(!$isPuisi && $fileKaryaTersedia)
                                <a href="{{ route('karya.show', $karya->id_karya) }}"
                                   class="work-image-link">
                                    <img class="work-image"
                                         src="{{ asset('storage/' . $karya->file_karya) }}"
                                         alt="{{ $karya->judul }}"
                                         loading="lazy">
                                </a>
                            @endif

                        </article>

                    @empty
                        <div class="empty">
                            <i class="fa-regular fa-images"
                               style="font-size:28px;color:#a85e79;"></i>

                            <h3>
                                {{ request('kategori')
                                    ? 'Belum ada karya kategori ' . request('kategori') . '.'
                                    : 'Belum ada karya tersedia.' }}
                            </h3>

                            <p>Coba pilih genre atau kata pencarian lainnya.</p>
                        </div>
                    @endforelse
                </div>

                <!-- PAGINATION SUDAH DIHAPUS -->

            </section>

            <!-- PANEL KANAN -->
            <aside class="right-panel">

                <section class="right-card">
                    <div class="right-heading">
                        <h3>
                            <i class="fa-solid fa-users"
                               style="color:var(--maroon);margin-right:6px;"></i>
                            Rekomendasi Kreator
                        </h3>
                        <span>Komunitas</span>
                    </div>

                    @forelse ($recommendedUsers as $recommended)
                        @php
                            $namaRekomendasi = $recommended->username ?: $recommended->nama;

                            $inisialRekomendasi = strtoupper(
                                substr($recommended->nama ?: 'K', 0, 1)
                            );

                            $fotoRekomendasiTersedia = $recommended->foto_profile
                                && $recommended->foto_profile !== 'default.png'
                                && \Illuminate\Support\Facades\Storage::disk('public')
                                    ->exists($recommended->foto_profile);
                        @endphp

                        <div class="recommendation">
                            <a href="{{ route('profil.user', $recommended->id_pengguna) }}"
                               class="recommendation-link">

                                <div class="creator-avatar">
                                    @if($fotoRekomendasiTersedia)
                                        <img src="{{ asset('storage/' . $recommended->foto_profile) }}"
                                             alt="Foto {{ $namaRekomendasi }}">
                                    @else
                                        {{ $inisialRekomendasi }}
                                    @endif
                                </div>

                                <div class="recommendation-info">
                                    <strong>{{ $namaRekomendasi }}</strong>
                                    <small>Kreator Ruang Karya</small>
                                </div>

                            </a>
                        </div>
                    @empty
                        <p class="empty-recommendation">
                            Kreator lain akan muncul di sini ketika tersedia.
                        </p>
                    @endforelse
                </section>

                <section class="right-card quote">
                    <div class="quote-mark">“</div>
                    <p>
                        Setiap karya memiliki cerita. Setiap cerita
                        layak menemukan pembacanya.
                    </p>
                    <small>— Ruang Karya</small>
                </section>

                <section class="right-card right-cta">
                    <h3>Ada karya baru?</h3>
                    <p>
                        Bagikan karyamu kepada komunitas Ruang Karya.
                    </p>
                </section>

            </aside>

        </div>
    </div>

</main>

<!-- NAVIGASI MOBILE -->
<nav class="mobile-bottom">

    <a href="{{ route('home') }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('jelajahi') }}" class="active">
        <i class="fa-solid fa-magnifying-glass"></i>
        <span>Jelajahi</span>
    </a>

    <div class="mobile-create-wrap">
        <button type="button" id="mobileCreateButton">
            <i class="fa-solid fa-plus plus"></i>
            <span>Buat Karya</span>
        </button>

        <div class="mobile-create-menu" id="mobileCreateMenu">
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
    // SIDEBAR MOBILE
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

    // DROPDOWN DESKTOP
    const createButton = document.getElementById('createButton');
    const createMenu = document.getElementById('createMenu');

    if (createButton && createMenu) {
        createButton.addEventListener('click', function(event) {
            event.stopPropagation();
            createMenu.classList.toggle('show');
        });

        document.addEventListener('click', function(event) {
            if (!createMenu.contains(event.target) &&
                !createButton.contains(event.target)) {
                createMenu.classList.remove('show');
            }
        });
    }

    // DROPDOWN MOBILE
    const mobileButton = document.getElementById('mobileCreateButton');
    const mobileMenu = document.getElementById('mobileCreateMenu');

    if (mobileButton && mobileMenu) {
        mobileButton.addEventListener('click', function(event) {
            event.stopPropagation();
            mobileMenu.classList.toggle('show');
        });

        document.addEventListener('click', function(event) {
            if (!mobileMenu.contains(event.target) &&
                !mobileButton.contains(event.target)) {
                mobileMenu.classList.remove('show');
            }
        });
    }

    // FOKUS PENCARIAN
    window.addEventListener('load', function() {
        const searchInput = document.getElementById('searchKarya');

        if (searchInput && window.innerWidth > 768) {
            searchInput.focus();
        }
    });
</script>

</body>
</html>
