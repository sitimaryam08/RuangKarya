
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Cerita | Ruang Karya</title>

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

        /* SIDEBAR - SAMA DENGAN BERANDA ADMIN */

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
            min-width: 38px;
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

        .admin-avatar img,
        .topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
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

        /* MAIN CONTENT */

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
            margin-bottom: 35px;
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
            min-width: 35px;
        }

        /* HEADING */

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

        .heading-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--maroon);
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .back-btn:hover {
            background: var(--pink);
        }

        /* DETAIL CARD */

        .detail-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 28px;
            margin-bottom: 25px;
        }

        .story-heading {
            border-bottom: 1px solid var(--border);
            padding-bottom: 22px;
            margin-bottom: 22px;
        }

        .story-label {
            display: inline-block;
            background: var(--pink);
            color: var(--maroon);
            font-size: 10px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 20px;
            margin-bottom: 13px;
        }

        .story-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: var(--text);
            margin-bottom: 10px;
            overflow-wrap: break-word;
        }

        .author {
            color: var(--muted);
            font-size: 12px;
        }

        .author i {
            color: var(--maroon);
            margin-right: 5px;
        }

        /* INFORMASI KARYA */

        .metadata {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .meta-item {
            background: #fcfafb;
            border: 1px solid var(--border);
            padding: 15px;
            border-radius: 10px;
            min-width: 0;
        }

        .meta-item small {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-bottom: 7px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .meta-item strong {
            font-size: 12px;
            color: #514448;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* ISI CERITA */

        .content-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--text);
            margin-bottom: 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid var(--border);
        }

        .story-content {
            font-size: 14px;
            line-height: 2;
            color: #554c4c;
            overflow-wrap: break-word;
            word-break: normal;
            max-width: 850px;
        }

        .story-content p {
            margin-bottom: 18px;
            text-align: justify;
        }

        .story-content div {
            margin-bottom: 10px;
        }

        .story-content h1,
        .story-content h2,
        .story-content h3 {
            font-family: 'Playfair Display', serif;
            color: var(--text);
            margin: 24px 0 12px;
            line-height: 1.5;
        }

        .story-content ul,
        .story-content ol {
            padding-left: 25px;
            margin-bottom: 18px;
        }

        .story-content blockquote {
            border-left: 3px solid var(--maroon);
            padding: 12px 18px;
            margin: 18px 0;
            background: #fcf7f8;
            color: #76666a;
        }

        .story-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .empty-content {
            color: var(--muted);
            font-style: italic;
            padding: 20px 0;
            font-size: 12px;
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

            .metadata {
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

            .heading-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .detail-card {
                padding: 20px 16px;
            }

            .story-heading h2 {
                font-size: 24px;
            }

            .metadata {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .story-content {
                font-size: 13px;
                line-height: 1.9;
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
        $adminNama = $admin->nama ?? session('admin_nama', 'Administrator');
        $fotoAdmin = $admin->foto_profile ?? null;

        $fotoAdminTersedia = !empty($fotoAdmin)
            && $fotoAdmin !== 'default.png'
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoAdmin);

        $isiCerita = $cerita->isi ?? $cerita->deskripsi ?? '';

        $isiCerita = html_entity_decode(
            $isiCerita,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $isiCerita = preg_replace(
            '#<(script|style)\b[^>]*>.*?</\1>#is',
            '',
            $isiCerita
        );

        $isiCerita = preg_replace(
            '/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]*)/i',
            '',
            $isiCerita
        );

        $isiCerita = preg_replace(
            '/(href|src)\s*=\s*(["\'])\s*javascript:.*?\2/i',
            '$1="#"',
            $isiCerita
        );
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

            <a href="{{ route('admin.cerita') }}" class="nav-link active">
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

        <!-- PROFIL ADMIN -->

        <div class="sidebar-bottom">

            <a href="{{ route('admin.profil-admin') }}" class="admin-profile">

                <div class="admin-avatar">
                    @if ($fotoAdminTersedia)
                        <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto profil admin">
                    @else
                        {{ strtoupper(substr($adminNama, 0, 1)) }}
                    @endif
                </div>

                <div class="admin-info">
                    <h4>{{ $adminNama }}</h4>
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

    <!-- OVERLAY MOBILE -->

    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- HEADER MOBILE -->

        <div class="mobile-header">

            <button class="menu-toggle" type="button"
                onclick="toggleSidebar()" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="mobile-brand">Ruang Karya.</div>

            <div class="topbar-avatar">
                @if ($fotoAdminTersedia)
                    <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto profil admin">
                @else
                    {{ strtoupper(substr($adminNama, 0, 1)) }}
                @endif
            </div>

        </div>

        <!-- TOPBAR -->

        <div class="topbar">
            <div class="topbar-right">

                <span>{{ $adminNama }}</span>

                <div class="topbar-avatar">
                    @if ($fotoAdminTersedia)
                        <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto profil admin">
                    @else
                        {{ strtoupper(substr($adminNama, 0, 1)) }}
                    @endif
                </div>

            </div>
        </div>

        <!-- PAGE HEADING -->

        <div class="page-heading">

            <div class="heading-row">

                <div>
                    <h1>Detail Cerita</h1>
                    <p>Lihat informasi dan isi cerita yang diunggah pengguna.</p>
                </div>

                <a href="{{ route('admin.cerita') }}" class="back-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

            </div>

        </div>

        <!-- DETAIL CERITA -->

        <section class="detail-card">

            <div class="story-heading">

                <span class="story-label">
                    <i class="fa-solid fa-book-open"></i>
                    DETAIL KARYA
                </span>

                <h2>{{ $cerita->judul ?? 'Tanpa Judul' }}</h2>

                <div class="author">
                    <i class="fa-solid fa-user"></i>

                    {{ $cerita->nama_pengguna ?? $cerita->nama_pencipta ?? 'Pengguna' }}

                    @if(!empty($cerita->username))
                        · {{ '@' . $cerita->username }}
                    @endif
                </div>

            </div>

            <!-- INFORMASI KARYA -->

            <div class="metadata">

                <div class="meta-item">
                    <small>Kategori</small>
                    <strong>{{ $cerita->nama_kategori ?? 'Tidak ada kategori' }}</strong>
                </div>

                <div class="meta-item">
                    <small>Genre</small>
                    <strong>{{ $cerita->nama_genre ?? $cerita->genre ?? 'Tidak ada genre' }}</strong>
                </div>

                <div class="meta-item">
                    <small>Tanggal Upload</small>
                    <strong>{{ $cerita->tanggal_upload ?? '-' }}</strong>
                </div>

                <div class="meta-item">
                    <small>Status</small>
                    <strong>{{ $cerita->status ?? '-' }}</strong>
                </div>

                <div class="meta-item">
                    <small>Hak Cipta</small>
                    <strong>{{ $cerita->hak_cipta ?? '-' }}</strong>
                </div>

                <div class="meta-item">
                    <small>ID Karya</small>
                    <strong>{{ $cerita->id_karya ?? '-' }}</strong>
                </div>

            </div>

            <!-- ISI CERITA -->

            <h3 class="content-title">Isi Cerita</h3>

            @if(trim(strip_tags($isiCerita)) !== '')

                <div class="story-content">
                    {!! $isiCerita !!}
                </div>

            @else

                <div class="empty-content">
                    <i class="fa-regular fa-file-lines"></i>
                    Cerita ini belum memiliki isi.
                </div>

            @endif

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

        <a href="{{ route('admin.cerita') }}" class="active">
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
