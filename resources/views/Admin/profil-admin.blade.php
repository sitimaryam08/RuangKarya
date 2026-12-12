<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin | Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fbf9f9;
            color: #392d31;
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
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #fff;
            border-right: 1px solid #eee7e7;
            padding: 30px 17px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            padding: 0 10px;
            margin-bottom: 45px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            color: #8e2029;
            font-size: 25px;
            font-weight: 800;
        }

        .brand p {
            color: #9b8990;
            font-size: 11px;
            margin-top: 5px;
        }

        .menu-label {
            color: #a5969a;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin: 0 10px 15px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 12px;
            border-radius: 10px;
            color: #67575d;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a i {
            width: 18px;
            font-size: 15px;
        }

        .menu a:hover,
        .menu a.active {
            background: #fbefef;
            color: #8e2029;
        }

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
            padding: 11px;
            border: 1px solid #eee2e2;
            border-radius: 11px;
            color: #8e6870;
            font-size: 12px;
            transition: .2s;
        }

        .logout:hover {
            background: #fff0f0;
            color: #8e2029;
        }

        /* MAIN */

        .main {
            margin-left: 240px;
            padding: 42px 50px;
            min-height: 100vh;
        }

        .page-container {
            max-width: 1120px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: #442b30;
        }

        .page-heading p {
            font-size: 13px;
            color: #9a8990;
            margin-top: 7px;
        }

        /* PROFIL ADMIN */

        .profile-card {
            background: #fff;
            border: 1px solid #eee5e3;
            border-radius: 17px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 18px rgba(60, 25, 30, .035);
        }

        .profile-photo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            background: #f8eeee;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8e2029;
            font-size: 25px;
            font-weight: 700;
            border: 3px solid #f0dddd;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info h3 {
            font-size: 19px;
            color: #402d32;
            margin-bottom: 5px;
        }

        .profile-info p {
            color: #95848a;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            background: #fbefef;
            color: #8e2029;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        /* COMPOSER */

        .composer {
            background: #fff;
            border: 1px solid #eee5e3;
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 38px;
            box-shadow: 0 4px 18px rgba(60, 25, 30, .035);
        }

        .composer-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #492d33;
            margin-bottom: 7px;
        }

        .composer-description {
            font-size: 12px;
            color: #a08e94;
            margin-bottom: 20px;
        }

        .composer textarea {
            width: 100%;
            min-height: 135px;
            resize: vertical;
            border: 1px solid #eee2e2;
            border-radius: 12px;
            padding: 17px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #493b3e;
            line-height: 1.8;
            background: #fffdfd;
        }

        .composer textarea:focus {
            border-color: #a84c54;
            box-shadow: 0 0 0 3px rgba(142, 32, 41, .06);
        }

        .composer textarea::placeholder {
            color: #b5a6aa;
        }

        .composer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 17px;
            flex-wrap: wrap;
        }

        .upload-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 14px;
            border: 1px solid #eee0df;
            border-radius: 9px;
            color: #80545a;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .upload-label:hover {
            background: #fff5f4;
            color: #8e2029;
        }

        .upload-label input {
            display: none;
        }

        .publish-button {
            border: none;
            border-radius: 9px;
            padding: 12px 23px;
            background: #8e2029;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .publish-button:hover {
            background: #6e151d;
            transform: translateY(-1px);
        }

        .file-name {
            display: block;
            margin-top: 10px;
            font-size: 11px;
            color: #8e2029;
        }

        .error-message {
            color: #c03945;
            font-size: 11px;
            margin-top: 7px;
        }

        .alert-success {
            background: #edf8ef;
            color: #327343;
            border: 1px solid #d5ebd9;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        /* JUDUL POSTINGAN */

        .post-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .post-section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: #442b30;
        }

        .post-count {
            font-size: 12px;
            color: #a08d93;
        }

        /* KARTU POSTINGAN */

        .post-card {
            position: relative;
            width: 100%;
            background: #fff;
            border: 1px solid #eee3df;
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: 0 6px 24px rgba(80, 30, 30, .055);
            transition: .25s ease;
        }

        .post-card:hover {
            box-shadow: 0 10px 28px rgba(80, 30, 30, .09);
            transform: translateY(-2px);
        }

        .post-card::before {
            content: "";
            display: block;
            height: 5px;
            background: linear-gradient(
                90deg,
                #791b25,
                #b65b5b,
                #e7c9b9
            );
        }

        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 25px 16px;
            gap: 15px;
        }

        .post-author {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .small-avatar {
            width: 49px;
            height: 49px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            background: #f8eeee;
            border: 2px solid #ead2cd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #831f29;
            font-weight: 700;
            font-size: 14px;
        }

        .small-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .post-author strong {
            display: block;
            color: #38272b;
            font-size: 14px;
            font-weight: 700;
        }

        .official-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
            color: #8b2630;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .post-author small {
            display: block;
            margin-top: 5px;
            color: #999096;
            font-size: 11px;
        }

        .delete-form {
            flex-shrink: 0;
        }

        .delete-button {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid #f0dddd;
            border-radius: 9px;
            background: #fffafa;
            color: #a43d45;
            font-size: 11px;
            cursor: pointer;
            transition: .2s;
        }

        .delete-button:hover {
            background: #8b2630;
            color: #fff;
        }

        .post-divider {
            height: 1px;
            margin: 0 25px;
            background: #f1e9e6;
        }

        .post-content {
            padding: 21px 25px 24px;
            color: #493b3e;
            font-size: 14px;
            line-height: 1.85;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .post-image {
            display: block;
            width: calc(100% - 50px);
            max-height: 430px;
            object-fit: contain;
            margin: 0 25px 25px;
            border-radius: 13px;
            background: #faf7f5;
            border: 1px solid #eee5e1;
        }

        /* EMPTY STATE */

        .empty-state {
            width: 100%;
            padding: 45px 20px;
            text-align: center;
            background: #fff;
            border: 1px dashed #e8d7d3;
            border-radius: 16px;
            color: #8c777b;
        }

        .empty-state i {
            font-size: 32px;
            color: #9a343d;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            color: #49343a;
            font-size: 16px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 12px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #a08e94;
            font-size: 11px;
            padding: 25px 0 10px;
        }

        /* RESPONSIVE */

        .mobile-header,
        .mobile-bottom {
            display: none;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
                padding: 25px 14px 18px;
            }

            .main {
                margin-left: 220px;
                padding: 35px 22px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 85px 16px 90px;
            }

            .mobile-header {
                display: flex;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 90;
                align-items: center;
                justify-content: space-between;
                background: #fff;
                padding: 15px 20px;
                border-bottom: 1px solid #eee5e3;
            }

            .mobile-header h2 {
                font-family: 'Playfair Display', serif;
                color: #8e2029;
                font-size: 21px;
            }

            .mobile-header span {
                color: #a08e94;
                font-size: 10px;
            }

            .mobile-bottom {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 90;
                background: #fff;
                border-top: 1px solid #eee5e3;
                justify-content: space-around;
                padding: 12px 5px;
            }

            .mobile-bottom a {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5px;
                color: #8d7b81;
                font-size: 10px;
            }

            .mobile-bottom a i {
                font-size: 18px;
            }

            .mobile-bottom a.active {
                color: #8e2029;
            }

            .page-heading h2 {
                font-size: 25px;
            }

            .profile-card {
                padding: 18px;
            }

            .profile-photo {
                width: 67px;
                height: 67px;
            }

            .profile-info h3 {
                font-size: 16px;
            }

            .composer {
                padding: 18px;
            }

            .post-header {
                padding: 17px;
            }

            .post-content {
                padding: 18px 17px;
                font-size: 13px;
            }

            .post-divider {
                margin: 0 17px;
            }

            .post-image {
                width: calc(100% - 34px);
                margin: 0 17px 18px;
            }

            .delete-button {
                padding: 8px 10px;
                font-size: 10px;
            }

            .post-section-heading h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    @php
        $namaAdmin = $admin->nama ?? session('admin_nama', 'Ruang Karya');
        $fotoAdmin = $admin->foto_profile ?? null;
        $inisial = strtoupper(substr($namaAdmin, 0, 1));
    @endphp

    <!-- HEADER MOBILE -->
    <div class="mobile-header">
        <h2>Ruang Karya</h2>
        <span>Administrator</span>
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h1>Ruang Karya.</h1>
            <p>Platform Publikasi Cerita</p>
        </div>

        <div class="menu-label">MENU</div>

        <nav class="menu">

            <a href="{{ route('admin.beranda') }}">
                <i class="fa-solid fa-house"></i>
                Beranda
            </a>

            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.pengguna') }}">
                <i class="fa-solid fa-users"></i>
                Data Pengguna
            </a>

            <a href="{{ route('admin.cerita') }}">
                <i class="fa-solid fa-book-open"></i>
                Data Cerita
            </a>

            <a href="{{ route('admin.kategori') }}">
                <i class="fa-solid fa-layer-group"></i>
                Kategori
            </a>

            <a href="{{ route('admin.analitik') }}">
                <i class="fa-solid fa-chart-pie"></i>
                Analitik
            </a>

            <a href="{{ route('admin.laporan') }}">
                <i class="fa-solid fa-file-lines"></i>
                Laporan
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="admin-sidebar-profile">

                @if ($fotoAdmin)
                    <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto Admin">
                @else
                    <div class="sidebar-avatar">{{ $inisial }}</div>
                @endif

                <div>
                    <strong>{{ $namaAdmin }}</strong>
                    <small>Administrator</small>
                </div>

            </div>

            <a href="{{ route('admin.logout') }}" class="logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="page-container">

            <div class="page-heading">
                <h2>Profil Admin</h2>
                <p>Kelola profil dan bagikan informasi terbaru dari Ruang Karya.</p>
            </div>

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- PROFIL ADMIN -->
            <section class="profile-card">

                <div class="profile-photo">
                    @if ($fotoAdmin)
                        <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto Admin">
                    @else
                        {{ $inisial }}
                    @endif
                </div>

                <div class="profile-info">
                    <h3>{{ $namaAdmin }}</h3>
                    <p>{{ $admin->email ?? '-' }}</p>

                    <span class="admin-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        Administrator Ruang Karya
                    </span>
                </div>

            </section>

            <!-- FORM POSTINGAN -->
            <section class="composer">

                <h3 class="composer-title">Bagikan Sesuatu</h3>

                <p class="composer-description">
                    Buat pengumuman atau bagikan informasi terbaru kepada pengguna Ruang Karya.
                </p>

                <form
                    action="{{ route('admin.profil-admin.posting') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <textarea
                        name="isi_postingan"
                        placeholder="Apa yang ingin kamu bagikan hari ini?"
                        required>{{ old('isi_postingan') }}</textarea>

                    @error('isi_postingan')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <div class="composer-bottom">

                        <div>
                            <label class="upload-label">
                                <i class="fa-regular fa-image"></i>
                                Tambahkan Foto
                                <input
                                    type="file"
                                    name="foto_postingan"
                                    id="fotoPostingan"
                                    accept=".jpg,.jpeg,.png">
                            </label>

                            <span class="file-name" id="fileName">
                                Foto opsional. Format JPG, JPEG, PNG maksimal 2 MB.
                            </span>

                            @error('foto_postingan')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="publish-button">
                            <i class="fa-solid fa-paper-plane"></i>
                            Terbitkan
                        </button>

                    </div>

                </form>

            </section>

            <!-- DAFTAR POSTINGAN -->
            <section class="post-section">

                <div class="post-section-heading">
                    <h2>Postingan Admin</h2>

                    <span class="post-count">
                        {{ $postingan->count() }} postingan
                    </span>
                </div>

                @forelse ($postingan as $post)

                    <article class="post-card">

                        <!-- HEADER POSTINGAN -->
                        <div class="post-header">

                            <div class="post-author">

                                <div class="small-avatar">
                                    @if ($fotoAdmin)
                                        <img
                                            src="{{ asset('storage/' . $fotoAdmin) }}"
                                            alt="Logo Ruang Karya">
                                    @else
                                        {{ $inisial }}
                                    @endif
                                </div>

                                <div>
                                    <strong>Ruang Karya</strong>

                                    <span class="official-label">
                                        <i class="fa-solid fa-circle-check"></i>
                                        PENGUMUMAN RESMI
                                    </span>

                                    <small>
                                        <i class="fa-regular fa-clock"></i>
                                        {{ $post->tanggal_posting
                                            ? $post->tanggal_posting->format('d M Y, H:i') . ' WIB'
                                            : '-' }}
                                    </small>
                                </div>

                            </div>

                            <!-- HAPUS POSTINGAN -->
                            <form
                                class="delete-form"
                                action="{{ route('admin.profil-admin.posting.hapus', $post->id_postingan) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus postingan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    <i class="fa-regular fa-trash-can"></i>
                                    Hapus
                                </button>

                            </form>

                        </div>

                        <div class="post-divider"></div>

                        <!-- ISI POSTINGAN -->
                        <div class="post-content">{{ $post->isi_postingan }}</div>

                        <!-- FOTO JIKA ADA -->
                        @if ($post->foto_postingan)
                            <img
                                src="{{ asset('storage/' . $post->foto_postingan) }}"
                                alt="Foto postingan"
                                class="post-image">
                        @endif

                    </article>

                @empty

                    <div class="empty-state">
                        <i class="fa-regular fa-newspaper"></i>

                        <h3>Belum Ada Postingan</h3>

                        <p>
                            Mulai bagikan informasi atau pengumuman dari Ruang Karya.
                        </p>
                    </div>

                @endforelse

            </section>

            <!-- FOOTER -->
            <footer class="footer">
                © {{ date('Y') }} Ruang Karya. All rights reserved.
            </footer>

        </div>

    </main>

    <!-- BOTTOM NAV MOBILE -->
    <nav class="mobile-bottom">

        <a href="{{ route('admin.beranda') }}">
            <i class="fa-solid fa-house"></i>
            Beranda
        </a>

        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-chart-line"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.cerita') }}">
            <i class="fa-solid fa-book-open"></i>
            Cerita
        </a>

        <a href="{{ route('admin.profil-admin') }}" class="active">
            <i class="fa-solid fa-user"></i>
            Profil
        </a>

    </nav>

    <script>
        const inputFoto = document.getElementById('fotoPostingan');
        const namaFile = document.getElementById('fileName');

        inputFoto.addEventListener('change', function () {
            if (this.files.length > 0) {
                namaFile.textContent = this.files[0].name;
            } else {
                namaFile.textContent =
                    'Foto opsional. Format JPG, JPEG, PNG maksimal 2 MB.';
            }
        });
    </script>

</body>
</html>