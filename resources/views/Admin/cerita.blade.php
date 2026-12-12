
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Cerita | Ruang Karya</title>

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
            background: transparent;
            width: 100%;
            cursor: pointer;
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

        /* WELCOME */

        .welcome-card {
            background: linear-gradient(120deg, #8e2029, #68141c);
            border-radius: 15px;
            padding: 27px 30px;
            color: white;
            margin-bottom: 27px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::after {
            content: '\f02d';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 85px;
            opacity: .12;
        }

        .welcome-card h3 {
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

        /* STATISTIK */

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
            color: #a08d93;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #eee5e3;
            border-radius: 13px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(80, 30, 40, .05);
        }

        .stat-icon {
            width: 47px;
            height: 47px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            background: #fbefef;
            color: #8e2029;
        }

        .stat-info p {
            color: #9a8990;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .stat-info h3 {
            font-size: 23px;
            font-weight: 800;
        }

        /* CONTENT */

        .panel {
            background: white;
            border: 1px solid #eee5e3;
            border-radius: 13px;
            padding: 21px;
            min-width: 0;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 14px;
            font-weight: 700;
        }

        .panel-header p {
            color: #a08e94;
            font-size: 11px;
            margin-top: 5px;
        }

        .search-box {
            position: relative;
            width: 260px;
            flex-shrink: 0;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #a08e94;
            font-size: 12px;
        }

        .search-box input {
            width: 100%;
            padding: 11px 13px 11px 36px;
            border: 1px solid #eee2e2;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 11px;
            background: white;
        }

        .search-box input:focus {
            border-color: #8e2029;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            text-align: left;
            color: #9a8990;
            font-size: 10px;
            font-weight: 600;
            padding: 12px 10px;
            border-bottom: 1px solid #eee5e3;
            white-space: nowrap;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #f4eff1;
            font-size: 11px;
            color: #655861;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fdfafb;
        }

        /* JUDUL CERITA BISA DIKLIK */

        .story-title {
            color: #392d31;
            font-weight: 700;
            max-width: 200px;
            line-height: 1.5;
            display: inline-block;
            transition: .2s;
        }

        .story-title:hover {
            color: #8e2029;
            text-decoration: underline;
        }

        .story-title i {
            font-size: 9px;
            margin-left: 4px;
            color: #a08e94;
        }

        .genre {
            display: inline-block;
            background: #fbefef;
            color: #8e2029;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .category {
            display: inline-block;
            background: #f1eef5;
            color: #8762a9;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .interaction-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #392d31;
            white-space: nowrap;
        }

        .interaction-count .fa-heart {
            color: #d94b65;
        }

        .interaction-count .fa-bookmark {
            color: #8e2029;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            background: #eaf7ef;
            color: #26845b;
            white-space: nowrap;
        }

        .status.draft {
            background: #fff5e9;
            color: #d28a38;
        }

        .status.other {
            background: #f1eef5;
            color: #8762a9;
        }

        .empty-state {
            text-align: center;
            padding: 35px 10px;
            color: #a08e94;
            font-size: 12px;
        }

        .empty-state i {
            display: block;
            font-size: 27px;
            margin-bottom: 10px;
            opacity: .5;
        }

        .no-result {
            display: none;
            text-align: center;
            padding: 25px 10px;
            color: #a08e94;
            font-size: 12px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #a08e94;
            font-size: 11px;
            padding: 25px 0 10px;
        }

        /* MOBILE */

        .mobile-header,
        .mobile-bottom {
            display: none;
        }

        @media (max-width: 1100px) {
            .main {
                padding: 35px 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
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

            .welcome-card {
                padding: 23px 20px;
            }

            .welcome-card h3 {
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

            .stat-info h3 {
                font-size: 21px;
            }

            .panel {
                padding: 16px;
            }

            .panel-header {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 15px;
            }

            .search-box {
                width: 100%;
            }

            .footer {
                padding-bottom: 20px;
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

            <a href="{{ route('admin.cerita') }}" class="active">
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

                @if ($fotoAdmin && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoAdmin))
                    <img src="{{ asset('storage/' . $fotoAdmin) }}" alt="Foto Admin">
                @else
                    <div class="sidebar-avatar">{{ $inisial }}</div>
                @endif

                <div>
                    <strong>{{ $namaAdmin }}</strong>
                    <small>Administrator</small>
                </div>

            </div>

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
    <main class="main">

        <div class="page-container">

            <!-- JUDUL HALAMAN -->
            <div class="page-heading">
                <h2>Data Cerita</h2>
                <p>Kelola dan pantau seluruh cerita yang diterbitkan pengguna Ruang Karya.</p>
            </div>

            <!-- WELCOME -->
            <section class="welcome-card">

                <h3>Kelola Cerita Ruang Karya</h3>

                <p>
                    Pantau seluruh cerita yang diunggah oleh pengguna.
                    Lihat informasi judul, penulis, kategori, genre,
                    jumlah like, jumlah simpan, tanggal publikasi,
                    dan status cerita melalui halaman ini.
                </p>

            </section>

            <!-- RINGKASAN -->
            <div class="section-heading">
                <h3>Ringkasan Cerita</h3>
                <span>Data keseluruhan</span>
            </div>

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div class="stat-info">
                        <p>Total Cerita</p>
                        <h3>{{ number_format($totalCerita ?? 0) }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-book"></i>
                    </div>

                    <div class="stat-info">
                        <p>Total Cerpen</p>
                        <h3>{{ number_format($totalCerpen ?? 0) }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-feather"></i>
                    </div>

                    <div class="stat-info">
                        <p>Total Puisi</p>
                        <h3>{{ number_format($totalPuisi ?? 0) }}</h3>
                    </div>
                </div>

            </section>

            <!-- DAFTAR CERITA -->
            <section class="panel">

                <div class="panel-header">

                    <div>
                        <h3>Daftar Cerita</h3>
                        <p>Informasi cerita, genre, serta jumlah interaksi pengguna.</p>
                    </div>

                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="searchCerita"
                            placeholder="Cari judul atau penulis..."
                        >
                    </div>

                </div>

                <div class="table-wrapper">

                    <table id="tabelCerita">

                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>JUDUL CERITA</th>
                                <th>PENULIS</th>
                                <th>KATEGORI</th>
                                <th>GENRE</th>
                                <th>LIKE</th>
                                <th>SIMPAN</th>
                                <th>TANGGAL UPLOAD</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse(($daftarCerita ?? []) as $index => $cerita)

                                @php
                                    $status = strtolower(trim($cerita->status ?? ''));

                                    if (in_array($status, ['terbitkan', 'terbit', 'diterbitkan', 'published', 'publish'])) {
                                        $statusClass = '';
                                        $statusLabel = 'Diterbitkan';
                                    } elseif (in_array($status, ['draft', 'draf'])) {
                                        $statusClass = 'draft';
                                        $statusLabel = 'Draft';
                                    } else {
                                        $statusClass = 'other';
                                        $statusLabel = $cerita->status
                                            ? ucfirst($cerita->status)
                                            : 'Tidak diketahui';
                                    }
                                @endphp

                                <tr class="baris-cerita">

                                    <td>{{ $index + 1 }}</td>

                                    <!-- JUDUL BISA DIKLIK KE DETAIL CERITA -->
                                    <td>
                                        <a
                                            href="{{ route('admin.detail-cerita', $cerita->id_karya) }}"
                                            class="story-title"
                                            title="Lihat detail cerita"
                                        >
                                            {{ $cerita->judul ?? 'Tanpa judul' }}
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>
                                    </td>

                                    <td>
                                        {{ $cerita->nama_pencipta ?: ($cerita->nama_pengguna ?? 'Pengguna') }}
                                    </td>

                                    <td>
                                        <span class="category">
                                            {{ $cerita->nama_kategori ?? 'Tidak ada kategori' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="genre">
                                            {{ $cerita->nama_genre ?? ($cerita->genre ?? 'Tidak ada genre') }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="interaction-count">
                                            <i class="fa-solid fa-heart"></i>
                                            {{ number_format($cerita->jumlah_like ?? 0) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="interaction-count">
                                            <i class="fa-solid fa-bookmark"></i>
                                            {{ number_format($cerita->jumlah_simpan ?? 0) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $cerita->tanggal_upload
                                            ? \Carbon\Carbon::parse($cerita->tanggal_upload)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <span class="status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <i class="fa-regular fa-folder-open"></i>
                                            Belum ada cerita.
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                    <div class="no-result" id="noResult">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cerita yang kamu cari tidak ditemukan.
                    </div>

                </div>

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

        <a href="{{ route('admin.pengguna') }}">
            <i class="fa-solid fa-users"></i>
            Pengguna
        </a>

        <a href="{{ route('admin.cerita') }}" class="active">
            <i class="fa-solid fa-book-open"></i>
            Cerita
        </a>

        <a href="{{ route('admin.laporan') }}">
            <i class="fa-solid fa-file-lines"></i>
            Laporan
        </a>

    </nav>

    <script>
        const searchInput = document.getElementById('searchCerita');
        const rows = document.querySelectorAll('.baris-cerita');
        const noResult = document.getElementById('noResult');

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let jumlahTampil = 0;

            rows.forEach(function (row) {
                const cocok = row.innerText.toLowerCase().includes(keyword);

                row.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }
            });

            noResult.style.display =
                jumlahTampil === 0 && rows.length > 0 ? 'block' : 'none';
        });
    </script>

</body>
</html>
