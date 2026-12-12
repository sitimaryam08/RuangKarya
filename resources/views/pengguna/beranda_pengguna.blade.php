
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Karya | Beranda</title>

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

        .mobile-header,
        .mobile-bottom {
            display: none;
        }

        .overlay {
            display: none;
        }

        .menu-toggle {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 9px;
            background: white;
            color: var(--maroon);
            font-size: 20px;
        }

        .mobile-brand {
            color: var(--maroon);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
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

        /* HALAMAN */

        .page {
            margin-left: 260px;
            padding: 25px 28px;
            min-height: 100vh;
        }

        .columns {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 265px;
            align-items: start;
            gap: 25px;
        }

        .main-feed {
            min-width: 0;
        }

        /* PANEL */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 18px;
            margin-bottom: 23px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        /* FEED */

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
            margin-bottom: 0;
        }

        .genre-tag {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #ead5dc;
            border-radius: 20px;
            background: #fff;
            color: var(--maroon);
            font-size: 10px;
            font-weight: 600;
        }

        .work-author {
            font-size: 12px;
            color: #6c5c65;
            margin-top: 12px;
        }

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

        /* POSTINGAN ADMIN */

        .admin-post {
            display: block;
            width: 100%;
            padding: 20px;
            margin: 15px 0;
            background: #fffdf8;
            border: 1px solid #eadfce;
            border-radius: 13px;
            box-shadow: 0 4px 12px rgba(65, 42, 30, 0.06);
            position: relative;
            overflow: hidden;
        }

        .admin-post:hover {
            background: #fffdf8;
            box-shadow: 0 7px 18px rgba(65, 42, 30, 0.09);
        }

        .admin-post-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 14px;
            border-bottom: 1px dashed #dfd1c0;
            margin-bottom: 16px;
        }

        .admin-post-avatar {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 50%;
            background: #8e1c1c;
            color: white;
            font-size: 18px;
        }

        .admin-post-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .admin-post-profile {
            flex: 1;
            min-width: 0;
        }

        .admin-post-profile strong {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #49302e;
            font-size: 13px;
        }

        .admin-post-profile strong i {
            color: #8e1c1c;
            font-size: 11px;
        }

        .admin-post-profile small {
            display: block;
            color: #9b8980;
            font-size: 11px;
            margin-top: 4px;
        }

        .admin-post-content {
            padding: 2px 3px;
        }

        .admin-post-content p {
            color: #65534b;
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .admin-post-image {
            margin-top: 15px;
            border-radius: 9px;
            overflow: hidden;
            background: #f5eee6;
        }

        .admin-post-image img {
            display: block;
            width: 100%;
            max-height: 380px;
            object-fit: contain;
        }

        /* LIKE, KOMENTAR, SIMPAN */

        .work-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 22px;
            margin-top: 17px;
        }

        .work-actions form {
            display: inline-flex;
            margin: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0;
            border: none;
            background: transparent;
            color: #82747c;
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .action-btn:hover {
            color: var(--maroon);
        }

        .action-btn i {
            font-size: 15px;
        }

        .work-image {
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
            order: 2;
        }

        .work-image-link .work-image {
            width: 100%;
            height: 125px;
        }

        /* KARTU PUISI */

        .work-card.puisi-card {
            display: block;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            margin: 12px 0;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.03);
            transition: .2s;
        }

        .work-card.puisi-card:first-child {
            padding-top: 18px;
        }

        .work-card.puisi-card:hover {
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

        .puisi-card .work-actions {
            margin-top: 14px;
        }

        .empty {
            width: 100%;
            padding: 30px 15px;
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

        .success {
            margin-bottom: 18px;
            padding: 12px 15px;
            border-radius: 9px;
            background: #e8f4ea;
            color: #285a37;
            font-size: 12px;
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
            margin-bottom: 22px;
        }

        .right-heading h3 {
            font-size: 19px;
            line-height: 1.4;
        }

        .right-heading span {
            color: var(--muted);
            font-size: 11px;
            white-space: nowrap;
        }

        .recommendation {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .recommendation:last-child {
            margin-bottom: 0;
        }

        .recommendation-link {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            min-width: 0;
            border-radius: 10px;
        }

        .recommendation-link:hover .recommendation-info strong {
            color: var(--maroon);
        }

        .recommendation .creator-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 54px;
            width: 54px;
            height: 54px;
            overflow: hidden;
            background: var(--pink);
            color: var(--maroon);
            border-radius: 50%;
            font-size: 16px;
            font-weight: 700;
        }

        .creator-avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .recommendation-info {
            flex: 1;
            min-width: 0;
        }

        .recommendation-info strong {
            display: block;
            font-size: 14px;
            overflow-wrap: anywhere;
            transition: .2s;
        }

        .recommendation-info small {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-recommendation {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .category-chip {
            border: 1px solid var(--border);
            background: #fff;
            padding: 7px 9px;
            border-radius: 20px;
            color: #6f6069;
            font-size: 10px;
        }

        .category-chip:hover {
            background: var(--pink);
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
            font-size: 16px;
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
            margin-bottom: 15px;
        }

        /* PENGGUNA DIIKUTI */

        .following-stories {
            margin-bottom: 23px;
        }

        .following-stories .section-heading > i {
            color: var(--maroon);
            font-size: 20px;
        }

        .stories-list {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            overflow-x: auto;
            padding: 5px 2px 12px;
        }

        .story-item {
            display: flex;
            flex: 0 0 72px;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            text-align: center;
        }

        .story-ring {
            width: 66px;
            height: 66px;
            padding: 3px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--maroon), #d889a8, #f4d5e1);
            transition: transform .2s ease;
        }

        .story-item:hover .story-ring {
            transform: scale(1.06);
        }

        .story-avatar {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 3px solid white;
            border-radius: 50%;
            background: var(--pink);
            color: var(--maroon);
            font-size: 22px;
            font-weight: 700;
        }

        .story-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .story-item span {
            max-width: 72px;
            overflow: hidden;
            color: var(--text);
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .stories-empty {
            width: 100%;
            padding: 12px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .stories-empty i {
            display: block;
            margin-bottom: 8px;
            color: var(--maroon);
            font-size: 23px;
        }

        /* DROPDOWN MOBILE */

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

            .work-image,
            .work-image-link {
                flex-basis: 150px;
                width: 150px;
            }

            .work-image-link .work-image {
                height: 115px;
            }

            .recommendation .creator-avatar {
                flex-basis: 48px;
                width: 48px;
                height: 48px;
            }
        }

        @media (max-width: 850px) {
            .columns {
                grid-template-columns: minmax(0, 1fr);
            }

            .right-panel {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
                gap: 12px;
            }

            .right-card {
                margin: 0;
            }
        }

        /* MOBILE */

        @media (max-width: 768px) {
            body {
                padding-bottom: 80px;
            }

            .sidebar {
                display: flex;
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
                width: 100%;
                margin-left: 0;
                padding: 0 0 85px;
            }

            .mobile-header {
                position: sticky;
                top: 0;
                z-index: 25;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                height: 62px;
                padding: 0 17px;
                margin-bottom: 0;
                background: white;
                border-bottom: 1px solid var(--border);
            }

            .mobile-header .avatar {
                flex: 0 0 38px;
                width: 38px;
                height: 38px;
            }

            .mobile-content {
                padding: 15px 17px 95px;
            }

            .columns {
                grid-template-columns: minmax(0, 1fr);
                gap: 18px;
            }

            .main-feed {
                width: 100%;
                min-width: 0;
            }

            .right-panel {
                display: grid;
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .right-card {
                margin: 0;
            }

            .panel {
                padding: 15px;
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
                -webkit-line-clamp: 2;
            }

            .work-image,
            .work-image-link {
                flex-basis: 105px;
                width: 105px;
                height: 95px;
            }

            .work-image-link .work-image {
                height: 95px;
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

            .read-more {
                font-size: 10px;
                margin-top: 8px;
            }

            .work-actions {
                gap: 13px;
                margin-top: 13px;
            }

            .action-btn {
                font-size: 10px;
                gap: 5px;
            }

            .action-btn i {
                font-size: 13px;
            }

            .right-heading h3 {
                font-size: 17px;
            }

            .work-card.puisi-card {
                padding: 15px;
                margin: 10px 0;
            }

            .puisi-card .work-info h3 {
                font-size: 18px;
            }

            .puisi-card .work-info p {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
                font-size: 12px;
                line-height: 1.8;
                white-space: normal;
            }

            /* POSTINGAN ADMIN MOBILE */

            .admin-post {
                padding: 16px;
                margin: 12px 0;
            }

            .admin-post-content p {
                font-size: 12px;
                line-height: 1.8;
            }

            .admin-post-image img {
                max-height: 260px;
            }

            /* NAVIGASI BAWAH */

            .mobile-bottom {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 66px;
                align-items: center;
                justify-content: space-around;
                padding: 5px 3px;
                padding-bottom: max(5px, env(safe-area-inset-bottom));
                background: white;
                border-top: 1px solid var(--border);
                z-index: 35;
            }

            .mobile-bottom > a,
            .mobile-bottom > .mobile-create-wrap > button {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                border: 0;
                background: transparent;
                color: var(--muted);
                font-family: 'DM Sans', sans-serif;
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
            }

            .stories-list {
                gap: 14px;
            }

            .story-ring {
                width: 60px;
                height: 60px;
            }
        }

        /* MOBILE KECIL */

        @media (max-width: 620px) {
            .mobile-content {
                padding: 15px 12px 95px;
            }

            .right-panel {
                grid-template-columns: 1fr;
            }

            .work-card {
                gap: 12px;
                padding: 17px 2px;
            }

            .work-info h3 {
                font-size: 16px;
            }

            .work-image,
            .work-image-link {
                flex-basis: 105px;
                width: 105px;
                height: 95px;
            }

            .work-image-link .work-image {
                height: 95px;
            }

            .work-actions {
                gap: 13px;
            }

            .stories-list {
                gap: 14px;
            }

            .story-ring {
                width: 60px;
                height: 60px;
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
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($me->foto_profile);
@endphp

<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">

    <a href="{{ route('home') }}" class="brand">
        Ruang Karya
        <small>Galeri Digital cerita</small>
    </a>

    <div class="nav-title">MENU</div>

    <a href="{{ route('home') }}" class="nav-link active">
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

    <a href="{{ route('karya.saya') }}" class="nav-link">
        <i class="fa-regular fa-folder-open"></i>
        Karya Saya
    </a>

    <div class="create-wrap">

        <button type="button"
                class="create-button"
                id="createButton"
                aria-expanded="false">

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

        <a href="{{ route('profil.show') }}"
           class="user-mini"
           title="Lihat Profil">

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
                    style="width:100%;border:0;background:transparent;cursor:pointer;">

                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Keluar

            </button>
        </form>

    </div>

</aside>

<!-- OVERLAY SIDEBAR -->

<div class="overlay"
     id="overlay"
     onclick="closeSidebar()">
</div>

<!-- HALAMAN UTAMA -->

<main class="page">

    <!-- HEADER MOBILE -->

    <div class="mobile-header">

        <button type="button"
                class="menu-toggle"
                onclick="toggleSidebar()"
                aria-label="Buka menu">

            <i class="fa-solid fa-bars"></i>

        </button>

        <div class="mobile-brand">
            Ruang Karya
        </div>

        <a href="{{ route('profil.show') }}"
           class="avatar"
           aria-label="Lihat profil">

            @if ($fotoProfilTersedia)
                <img src="{{ asset('storage/' . $me->foto_profile) }}"
                     alt="Foto profil">
            @else
                {{ $myInitial }}
            @endif

        </a>

    </div>

    <div class="mobile-content">

        @if (session('success'))
            <div class="success" id="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="columns">

            <!-- FEED TENGAH -->

            <section class="main-feed">

                <!-- PENGGUNA YANG KAMU IKUTI -->

                <section class="panel following-stories">

                    <div class="section-heading">

                        <div>
                            <h2>Pengguna yang Kamu Ikuti</h2>
                            <p>Lihat kreator yang kamu ikuti di Ruang Karya.</p>
                        </div>

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div class="stories-list">

                        @forelse (($penggunaDiikuti ?? collect()) as $diikuti)

                            @php
                                $namaDiikuti = $diikuti->username ?: $diikuti->nama;
                                $fotoDiikuti = $diikuti->foto_profile;

                                $fotoDiikutiTersedia = $fotoDiikuti
                                    && $fotoDiikuti !== 'default.png'
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoDiikuti);
                            @endphp

                            <a href="{{ route('profil.user', $diikuti->id_pengguna) }}"
                               class="story-item"
                               title="Lihat profil {{ $namaDiikuti }}">

                                <div class="story-ring">

                                    <div class="story-avatar">

                                        @if ($fotoDiikutiTersedia)
                                            <img src="{{ asset('storage/' . $fotoDiikuti) }}"
                                                 alt="Foto {{ $namaDiikuti }}"
                                                 loading="lazy">
                                        @else
                                            {{ strtoupper(substr($namaDiikuti ?: 'K', 0, 1)) }}
                                        @endif

                                    </div>

                                </div>

                                <span>
                                    {{ \Illuminate\Support\Str::limit($namaDiikuti, 12) }}
                                </span>

                            </a>

                        @empty

                            <div class="stories-empty">
                                <i class="fa-solid fa-user-plus"></i>
                                <p>Kamu belum mengikuti kreator.</p>
                            </div>

                        @endforelse

                    </div>

                </section>

                <!-- FEED KARYA DAN POSTINGAN ADMIN -->

                <section id="karya-terbaru">

                    <div class="work-grid">

                        @forelse ($feed as $item)

                            {{-- ITEM DARI ADMIN --}}

                            @if ($item->jenis === 'admin')

                                @php
                                    $info = $item->data;

                                    $fotoInfoTersedia = $info->foto_postingan
                                        && \Illuminate\Support\Facades\Storage::disk('public')->exists($info->foto_postingan);

                                    $admin = $info->admin ?? null;

                                    $namaAdmin = $admin->nama_admin
                                        ?? $admin->nama
                                        ?? 'Admin Ruang Karya';

                                    $fotoAdmin = $admin->foto_profile
                                        ?? $admin->foto_admin
                                        ?? null;

                                    $fotoAdminTersedia = $fotoAdmin
                                        && $fotoAdmin !== 'default.png'
                                        && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoAdmin);

                                    $inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
                                @endphp

                                <article class="admin-post">

                                    <div class="admin-post-header">

                                        <div class="admin-post-avatar">

                                            @if ($fotoAdminTersedia)
                                                <img src="{{ asset('storage/' . $fotoAdmin) }}"
                                                     alt="Foto profil {{ $namaAdmin }}"
                                                     loading="lazy">
                                            @else
                                                {{ $inisialAdmin }}
                                            @endif

                                        </div>

                                        <div class="admin-post-profile">

                                            <strong>
                                                {{ $namaAdmin }}
                                                <i class="fa-solid fa-circle-check"></i>
                                            </strong>

                                            <small>
                                                Admin
                                                @if ($info->tanggal_posting)
                                                    · {{ \Carbon\Carbon::parse($info->tanggal_posting)->format('d M Y') }}
                                                @endif
                                            </small>

                                        </div>

                                    </div>

                                    <div class="admin-post-content">

                                        <p>{{ $info->isi_postingan }}</p>

                                        @if ($fotoInfoTersedia)

                                            <div class="admin-post-image">

                                                <img src="{{ asset('storage/' . $info->foto_postingan) }}"
                                                     alt="Postingan admin"
                                                     loading="lazy">

                                            </div>

                                        @endif

                                    </div>

                                </article>

                            {{-- ITEM DARI PENGGUNA --}}

                            @else

                                @php
                                    $karya = $item->data;

                                    $namaPencipta = $karya->pengguna->username
                                        ?? $karya->pengguna->nama
                                        ?? $karya->nama_pencipta
                                        ?? 'Kreator';

                                    $fileKaryaTersedia = $karya->file_karya
                                        && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->file_karya);

                                    $jenisKarya = strtolower($karya->kategori->nama_kategori ?? '');
                                    $isPuisi = str_contains($jenisKarya, 'puisi');

                                    $namaGenre = $karya->nama_genre ?? null;
                                @endphp

                                <article class="work-card {{ $isPuisi ? 'puisi-card' : '' }}">

                                    <div class="work-info">

                                        <div class="work-tags">

                                            <span class="tag">
                                                {{ $karya->kategori->nama_kategori ?? 'Tanpa kategori' }}
                                            </span>

                                            @if (!empty($namaGenre))
                                                <span class="genre-tag">
                                                    {{ $namaGenre }}
                                                </span>
                                            @endif

                                        </div>

                                        <h3>{{ $karya->judul }}</h3>

                                        <p>
                                            {{ \Illuminate\Support\Str::limit($karya->deskripsi ?: '', 150) }}
                                        </p>

                                        <div class="work-author">

                                            <i class="fa-regular fa-user"></i>
                                            {{ $namaPencipta }}

                                            @if ($karya->tanggal_upload)
                                                · {{ \Carbon\Carbon::parse($karya->tanggal_upload)->format('d M Y') }}
                                            @endif

                                        </div>

                                        <!-- LIKE, KOMENTAR, SIMPAN -->

                                        <div class="work-actions">

                                            <!-- LIKE -->

                                            <form action="{{ route('karya.like', $karya->id_karya) }}"
                                                  method="POST">

                                                @csrf

                                                <button type="submit"
                                                        class="action-btn"
                                                        aria-label="Like karya"
                                                        style="color: {{ $karya->sudah_dilike ? '#e60023' : '#82747c' }};">

                                                    <i class="{{ $karya->sudah_dilike
                                                        ? 'fa-solid fa-heart'
                                                        : 'fa-regular fa-heart' }}"></i>

                                                    <span>{{ $karya->likes_count ?? 0 }}</span>

                                                </button>

                                            </form>

                                            <!-- KOMENTAR -->

                                            <a href="{{ route('karya.show', $karya) }}#komentar"
                                               class="action-btn"
                                               aria-label="Lihat komentar">

                                                <i class="fa-regular fa-comment"></i>
                                                <span>{{ $karya->komentar_count ?? 0 }}</span>

                                            </a>

                                            <!-- SIMPAN -->

                                            <form action="{{ route('karya.favorit', $karya->id_karya) }}"
                                                  method="POST">

                                                @csrf

                                                <button type="submit"
                                                        class="action-btn"
                                                        aria-label="Simpan karya"
                                                        style="color: {{ $karya->sudah_disimpan ? '#e60023' : '#82747c' }};">

                                                    <i class="{{ $karya->sudah_disimpan
                                                        ? 'fa-solid fa-bookmark'
                                                        : 'fa-regular fa-bookmark' }}"></i>

                                                    <span>{{ $karya->favorits_count ?? 0 }}</span>

                                                </button>

                                            </form>

                                        </div>

                                        <a class="read-more"
                                           href="{{ route('karya.show', $karya) }}">

                                            Baca selengkapnya
                                            <i class="fa-solid fa-arrow-right"></i>

                                        </a>

                                    </div>

                                    <!-- GAMBAR KARYA -->

                                    @if (!$isPuisi && $fileKaryaTersedia)

                                        <a href="{{ route('karya.show', $karya) }}"
                                           class="work-image-link">

                                            <img class="work-image"
                                                 src="{{ asset('storage/' . $karya->file_karya) }}"
                                                 alt="{{ $karya->judul }}"
                                                 loading="lazy">

                                        </a>

                                    @endif

                                </article>

                            @endif

                        @empty

                            <div class="empty">

                                <i class="fa-regular fa-images"
                                   style="font-size:28px;color:#a85e79;"></i>

                                <h3>Belum ada karya.</h3>

                                <p>
                                    Jadilah kreator pertama yang membagikan
                                    karya atau cerita di Ruang Karya.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </section>

            </section>

            <!-- PANEL KANAN -->

            <aside class="right-panel" id="rekomendasi">

                <!-- REKOMENDASI KREATOR -->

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
                            $namaKreator = $recommended->username ?: $recommended->nama;

                            $inisialKreator = strtoupper(
                                substr($recommended->nama ?: $recommended->username ?: 'K', 0, 1)
                            );

                            $fotoKreatorTersedia = $recommended->foto_profile
                                && $recommended->foto_profile !== 'default.png'
                                && \Illuminate\Support\Facades\Storage::disk('public')->exists($recommended->foto_profile);
                        @endphp

                        <div class="recommendation">

                            <a href="{{ route('profil.user', $recommended->id_pengguna) }}"
                               class="recommendation-link"
                               title="Lihat profil {{ $namaKreator }}">

                                <div class="creator-avatar">

                                    @if ($fotoKreatorTersedia)
                                        <img src="{{ asset('storage/' . $recommended->foto_profile) }}"
                                             alt="Foto profil {{ $namaKreator }}"
                                             loading="lazy">
                                    @else
                                        {{ $inisialKreator }}
                                    @endif

                                </div>

                                <div class="recommendation-info">

                                    <strong>{{ $namaKreator }}</strong>
                                    <small>Kreator Ruang Karya</small>

                                </div>

                            </a>

                        </div>

                    @empty

                        <p class="empty-recommendation">
                            Kreator lain akan muncul di sini ketika tersedia.
                            Ajak temanmu bergabung ke Ruang Karya!
                        </p>

                    @endforelse

                </section>

                <!-- KATEGORI POPULER -->

                <section class="right-card" id="kategori">

                    <div class="right-heading">

                        <h3>
                            <i class="fa-solid fa-shapes"
                               style="color:var(--maroon);margin-right:6px;"></i>
                            Kategori Populer
                        </h3>

                    </div>

                    <div class="category-list">

                        <a href="#karya-terbaru" class="category-chip">
                            Cerpen
                        </a>

                        <a href="#karya-terbaru" class="category-chip">
                            Puisi
                        </a>

                    </div>

                </section>

                <!-- KUTIPAN -->

                <section class="right-card quote">

                    <div class="quote-mark">“</div>

                    <p>
                        Setiap karya memiliki cerita. Setiap cerita
                        layak menemukan pembacanya.
                    </p>

                    <small>— Ruang Karya</small>

                </section>

                <!-- AJAKAN MEMBUAT KARYA -->

                <section class="right-card right-cta">

                    <h3>Ada karya baru?</h3>

                    <p>
                        Bagikan cerpen dan puisi
                        kepada komunitas.
                    </p>

                </section>

            </aside>

        </div>

    </div>

</main>

<!-- NAVIGASI MOBILE -->

<nav class="mobile-bottom">

    <a href="{{ route('home') }}" class="active">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('jelajahi') }}">
        <i class="fa-solid fa-magnifying-glass"></i>
        <span>Jelajahi</span>
    </a>

    <div class="mobile-create-wrap">

        <button type="button"
                id="mobileCreateButton"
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
            if (!createMenu.contains(event.target) &&
                !createButton.contains(event.target)) {

                createMenu.classList.remove('show');
                createButton.setAttribute('aria-expanded', 'false');
            }
        });
    }


    /* PESAN SUKSES */

    document.addEventListener('DOMContentLoaded', function() {

        const pesan = document.getElementById('success-message');

        if (pesan) {

            setTimeout(function() {

                pesan.style.transition = 'opacity 0.4s ease';
                pesan.style.opacity = '0';

                setTimeout(function() {
                    pesan.remove();
                }, 400);

            }, 10000);
        }
    });


    /* DROPDOWN MOBILE */

    document.addEventListener('DOMContentLoaded', function() {

        const tombol = document.getElementById('mobileCreateButton');
        const menu = document.getElementById('mobileCreateMenu');

        if (!tombol || !menu) return;

        tombol.addEventListener('click', function(event) {

            event.preventDefault();
            event.stopPropagation();

            const isOpen = menu.classList.toggle('show');

            tombol.setAttribute('aria-expanded', isOpen);
        });

        document.addEventListener('click', function(event) {

            if (!menu.contains(event.target) &&
                !tombol.contains(event.target)) {

                menu.classList.remove('show');
                tombol.setAttribute('aria-expanded', 'false');
            }
        });
    });

</script>

</body>
</html>
