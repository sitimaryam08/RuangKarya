
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaturan Profil | Ruang Karya</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --maroon:#8e1c1c;
    --maroon-dark:#b93a3a;
    --pink:#fff0f0;
    --background:#fcfafb;
    --white:#fff;
    --text:#30252b;
    --muted:#8b7e85;
    --border:#eee6e9;
}

* {
    box-sizing:border-box;
    margin:0;
    padding:0;
}

html { scroll-behavior:smooth; }

body {
    font-family:'DM Sans',sans-serif;
    color:var(--text);
    background:var(--background);
}

a {
    color:inherit;
    text-decoration:none;
}

button,input { font:inherit; }
button { cursor:pointer; }

/* SIDEBAR */

.sidebar {
    position:fixed;
    inset:0 auto 0 0;
    width:240px;
    padding:26px 17px;
    background:white;
    border-right:1px solid var(--border);
    display:flex;
    flex-direction:column;
    z-index:20;
    overflow-y:auto;
}

.brand {
    display:block;
    padding:0 10px;
    margin-bottom:35px;
    font-family:'Playfair Display',serif;
    font-size:25px;
    font-weight:700;
    color:var(--maroon);
}

.brand small {
    display:block;
    margin-top:5px;
    font-family:'DM Sans',sans-serif;
    font-size:10px;
    font-weight:400;
    color:var(--muted);
}

.nav-title {
    padding:10px;
    color:#a0959b;
    font-size:10px;
    letter-spacing:1.4px;
    font-weight:700;
}

.nav-link {
    display:flex;
    align-items:center;
    gap:13px;
    padding:12px;
    margin-bottom:5px;
    border:0;
    border-radius:10px;
    color:#655861;
    font-size:13px;
    transition:.2s;
    background:transparent;
    text-align:left;
    width:100%;
}

.nav-link i {
    width:18px;
    text-align:center;
    font-size:16px;
    flex-shrink:0;
}

.nav-link:hover,
.nav-link.active {
    color:var(--maroon);
    background:var(--pink);
}

.nav-link.active { font-weight:700; }

.sidebar-footer {
    margin-top:auto;
    border-top:1px solid var(--border);
    padding-top:15px;
}

.admin-mini {
    display:flex;
    gap:10px;
    align-items:center;
    padding:10px 5px 15px;
    border-radius:10px;
}

.admin-mini:hover { background:var(--pink); }

.avatar {
    display:grid;
    place-items:center;
    flex:0 0 38px;
    width:38px;
    height:38px;
    overflow:hidden;
    background:var(--pink);
    color:var(--maroon);
    border-radius:50%;
    font-weight:700;
}

.avatar img {
    display:block;
    width:100%;
    height:100%;
    object-fit:cover;
}

.admin-details { min-width:0; }

.admin-details strong {
    display:block;
    font-size:12px;
    overflow-wrap:anywhere;
}

.admin-details small {
    display:block;
    color:var(--muted);
    margin-top:4px;
    font-size:10px;
}

/* PAGE */

.page {
    margin-left:240px;
    padding:25px 28px;
}

.topbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    margin-bottom:24px;
}

.breadcrumb h2 {
    font-family:'Playfair Display',serif;
    font-size:22px;
}

.breadcrumb p {
    color:var(--muted);
    font-size:11px;
    margin-top:5px;
}

.profile {
    display:flex;
    align-items:center;
    gap:10px;
    padding:5px 8px;
    border-radius:12px;
}

.profile:hover { background:var(--pink); }

.profile strong {
    display:block;
    font-size:12px;
}

.profile small {
    display:block;
    margin-top:3px;
    color:var(--muted);
    font-size:10px;
}

.columns {
    display:grid;
    grid-template-columns:minmax(0,1fr) 265px;
    align-items:start;
    gap:25px;
}

.main-feed,.right-panel { min-width:0; }

.success,.error-message {
    padding:12px 15px;
    border-radius:9px;
    margin-bottom:18px;
    font-size:12px;
    line-height:1.7;
}

.success {
    background:#e8f4ea;
    color:#285a37;
}

.error-message {
    background:#fff0f0;
    color:#a3213d;
}

/* PROFILE CARD */

.panel,.right-card,.edit-section {
    background:white;
    border:1px solid var(--border);
    border-radius:15px;
}

.panel {
    padding:20px;
    margin-bottom:23px;
}

.profile-cover {
    height:130px;
    position:relative;
    overflow:hidden;
    border-radius:12px;
    background:
        radial-gradient(circle at 85% 10%,#e9bdce 0,transparent 25%),
        radial-gradient(circle at 12% 100%,#edcdd9 0,transparent 30%),
        linear-gradient(120deg,#f5e6ec,#fff8f6);
}

.cover-icon {
    position:absolute;
    right:25px;
    top:25px;
    color:#b67891;
    font-size:36px;
    transform:rotate(10deg);
}

.profile-content { padding:0 8px 5px; }

.profile-top {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
    margin-top:-42px;
    position:relative;
}

.profile-picture {
    display:grid;
    place-items:center;
    flex:0 0 100px;
    width:100px;
    height:100px;
    overflow:hidden;
    border:5px solid white;
    border-radius:50%;
    background:var(--pink);
    color:var(--maroon);
    font-family:'Playfair Display',serif;
    font-size:34px;
    font-weight:700;
    box-shadow:0 3px 16px #49203415;
}

.profile-picture img {
    width:100%;
    height:100%;
    object-fit:cover;
}

.profile-actions {
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    padding-bottom:5px;
}

.button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding:10px 13px;
    border:1px solid var(--border);
    border-radius:9px;
    background:white;
    color:var(--maroon);
    font-size:11px;
    font-weight:700;
    transition:.2s;
}

.button:hover { background:var(--pink); }

.button-primary {
    background:var(--maroon);
    border-color:var(--maroon);
    color:white;
}

.button-primary:hover {
    background:var(--maroon-dark);
    color:white;
}

.identity { margin-top:15px; }

.identity h1 {
    font-family:'Playfair Display',serif;
    font-size:27px;
    overflow-wrap:anywhere;
}

.username {
    display:block;
    margin-top:4px;
    font-size:12px;
    color:var(--muted);
}

.bio {
    margin-top:11px;
    color:#766570;
    font-size:12px;
    line-height:1.8;
    overflow-wrap:anywhere;
}

.creator-label {
    display:inline-flex;
    align-items:center;
    gap:7px;
    margin-top:10px;
    padding:7px 10px;
    background:var(--pink);
    color:var(--maroon);
    border-radius:20px;
    font-size:10px;
    font-weight:700;
}

/* EDIT FORM */

.edit-section {
    padding:22px;
    margin-top:23px;
}

.section-heading { margin-bottom:18px; }

.section-heading h2 {
    font-family:'Playfair Display',serif;
    font-size:22px;
}

.section-heading p {
    font-size:11px;
    color:var(--muted);
    line-height:1.7;
    margin-top:5px;
}

.edit-form {
    padding:18px;
    background:#fffdfd;
    border:1px solid var(--border);
    border-radius:13px;
}

.form-title {
    margin-bottom:7px;
    font-size:15px;
    font-weight:700;
}

.form-subtitle {
    margin-bottom:22px;
    color:var(--muted);
    font-size:11px;
    line-height:1.8;
}

.photo-section {
    display:flex;
    align-items:center;
    gap:17px;
    padding:16px;
    margin-bottom:24px;
    background:#fff8fa;
    border:1px solid var(--border);
    border-radius:12px;
}

.photo-preview {
    display:grid;
    place-items:center;
    width:76px;
    height:76px;
    flex-shrink:0;
    overflow:hidden;
    border-radius:50%;
    background:var(--pink);
    color:var(--maroon);
    font-family:'Playfair Display',serif;
    font-size:27px;
    font-weight:700;
}

.photo-preview img {
    width:100%;
    height:100%;
    object-fit:cover;
}

.photo-info { flex:1; min-width:0; }

.photo-info h3 {
    margin-bottom:7px;
    font-size:13px;
    overflow-wrap:anywhere;
}

.photo-info p {
    margin-bottom:10px;
    color:var(--muted);
    font-size:11px;
    line-height:1.7;
}

.file-input { display:none; }

.photo-button {
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:8px 12px;
    background:var(--pink);
    color:var(--maroon);
    border-radius:7px;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
}

.file-name {
    display:block;
    margin-top:7px;
    color:var(--muted);
    font-size:10px;
    overflow-wrap:anywhere;
}

.form-group { margin-bottom:20px; }

.form-group label {
    display:block;
    margin-bottom:8px;
    font-size:12px;
    font-weight:700;
}

.field-description {
    margin-bottom:10px;
    color:var(--muted);
    font-size:11px;
    line-height:1.7;
}

.form-group input {
    display:block;
    width:100%;
    padding:12px 14px;
    background:white;
    border:1px solid #e7d8de;
    border-radius:8px;
    outline:none;
    color:var(--text);
    font-size:12px;
    transition:.2s;
}

.form-group input:focus {
    border-color:var(--maroon);
    box-shadow:0 0 0 3px #722f430b;
}

.field-hint {
    color:var(--muted);
    font-size:10px;
    line-height:1.7;
}

.field-error {
    margin-top:7px;
    color:#bb3048;
    font-size:11px;
    line-height:1.6;
}

.form-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    flex-wrap:wrap;
    padding-top:20px;
    border-top:1px solid var(--border);
}

.footer-note {
    max-width:260px;
    color:var(--muted);
    font-size:10px;
    line-height:1.7;
}

.form-actions {
    display:flex;
    align-items:center;
    gap:9px;
}

/* RIGHT PANEL */

.right-card {
    padding:17px;
    margin-bottom:18px;
}

.right-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    margin-bottom:17px;
}

.right-heading h3 { font-size:14px; }

.account-preview { text-align:center; }

.preview-avatar {
    display:grid;
    place-items:center;
    width:68px;
    height:68px;
    overflow:hidden;
    margin:0 auto 12px;
    border-radius:50%;
    background:var(--pink);
    color:var(--maroon);
    font-family:'Playfair Display',serif;
    font-size:26px;
    font-weight:700;
}

.preview-avatar img {
    width:100%;
    height:100%;
    object-fit:cover;
}

.account-preview h3 {
    font-size:13px;
    overflow-wrap:anywhere;
}

.account-preview p {
    margin-top:5px;
    color:var(--muted);
    font-size:10px;
}

.right-divider {
    height:1px;
    margin:17px 0;
    background:var(--border);
}

.account-detail {
    display:flex;
    align-items:flex-start;
    gap:10px;
    margin-top:14px;
    text-align:left;
}

.detail-icon {
    display:grid;
    place-items:center;
    flex:0 0 32px;
    width:32px;
    height:32px;
    border-radius:9px;
    background:var(--pink);
    color:var(--maroon);
    font-size:13px;
}

.detail-text small {
    display:block;
    color:var(--muted);
    font-size:10px;
}

.detail-text strong {
    display:block;
    margin-top:4px;
    font-size:11px;
    overflow-wrap:anywhere;
}

.quote {
    background:var(--pink);
    border-color:transparent;
}

.quote-mark {
    color:#b67891;
    font-family:Georgia,serif;
    font-size:33px;
    line-height:1;
}

.quote p {
    margin:8px 0 12px;
    color:#78465a;
    font-family:'Playfair Display',serif;
    font-size:16px;
    line-height:1.7;
}

.quote small {
    color:#8b6575;
    font-size:10px;
}

/* MOBILE */

.mobile-bottom { display:none; }

@media(max-width:1120px) {
    .sidebar { width:195px; }
    .page { margin-left:195px; padding:22px; }
    .columns {
        grid-template-columns:minmax(0,1fr) 235px;
        gap:16px;
    }
}

@media(max-width:850px) {
    .columns { grid-template-columns:minmax(0,1fr); }

    .right-panel {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        align-items:start;
        gap:12px;
    }

    .right-card { margin:0; }
}

@media(max-width:620px) {
    body { padding-bottom:80px; }

    .sidebar { display:none; }

    .page {
        margin-left:0;
        padding:15px 12px 30px;
    }

    .topbar { margin-bottom:17px; }

    .profile { gap:5px; padding:3px; }
    .profile-info { display:none; }

    .panel { padding:15px; }
    .profile-cover { height:110px; }

    .profile-picture {
        flex-basis:82px;
        width:82px;
        height:82px;
        font-size:28px;
    }

    .identity h1 { font-size:24px; }

    .profile-actions .button {
        padding:9px;
        font-size:10px;
    }

    .edit-section { padding:15px; }
    .edit-form { padding:13px; }

    .photo-section {
        align-items:flex-start;
        gap:12px;
        padding:12px;
    }

    .photo-preview {
        width:60px;
        height:60px;
    }

    .form-footer {
        align-items:stretch;
        flex-direction:column;
    }

    .form-actions { width:100%; }

    .form-actions .button { flex:1; }

    .right-panel { grid-template-columns:1fr; }

    .mobile-bottom {
        display:flex;
        position:fixed;
        bottom:0;
        left:0;
        right:0;
        align-items:center;
        justify-content:space-around;
        padding:10px 6px max(10px,env(safe-area-inset-bottom));
        background:white;
        border-top:1px solid var(--border);
        z-index:60;
    }

    .mobile-bottom>a {
        display:flex;
        flex-direction:column;
        align-items:center;
        gap:4px;
        color:#6e5c66;
        font-size:10px;
    }

    .mobile-bottom i { font-size:20px; }

    .mobile-bottom a.active { color:var(--maroon); }
}
</style>
</head>

<body>

@php
    $me = $admin;
    $namaTampil = $me->nama ?: 'Administrator';
    $inisial = strtoupper(mb_substr($namaTampil, 0, 1));

    $fotoAdminAda = $me->foto_profile
        && $me->foto_profile !== 'default.png'
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($me->foto_profile);

    $fotoUrl = $fotoAdminAda
        ? asset('storage/' . $me->foto_profile)
        : null;
@endphp

<!-- SIDEBAR -->
<aside class="sidebar">

    <a href="{{ route('admin.beranda') }}" class="brand">
        Ruang Karya
        <small>Galeri Digital Cerita</small>
    </a>

    <div class="nav-title">MENU UTAMA</div>

    <a href="{{ route('admin.beranda') }}" class="nav-link">
        <i class="fa-solid fa-house"></i>
        Beranda
    </a>

    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="fa-solid fa-chart-pie"></i>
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

    <a href="{{ route('admin.kategori') }}" class="nav-link">
        <i class="fa-solid fa-layer-group"></i>
        Kategori
    </a>

    <a href="{{ route('admin.analitik') }}" class="nav-link">
        <i class="fa-solid fa-chart-line"></i>
        Analitik
    </a>

    <a href="{{ route('admin.laporan') }}" class="nav-link">
        <i class="fa-solid fa-file-lines"></i>
        Laporan
    </a>

    <div class="sidebar-footer">

        <a href="{{ route('admin.profil-admin') }}" class="admin-mini">
            <div class="avatar">
                @if($fotoAdminAda)
                    <img src="{{ $fotoUrl }}" alt="Foto admin">
                @else
                    {{ $inisial }}
                @endif
            </div>

            <div class="admin-details">
                <strong>{{ $namaTampil }}</strong>
                <small>Administrator</small>
            </div>
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Keluar
            </button>
        </form>

    </div>
</aside>


<!-- MAIN PAGE -->
<main class="page">

    <div class="topbar">
        <div class="breadcrumb">
            <h2>Pengaturan Profil</h2>
        </div>

        <a href="{{ route('admin.profil-admin') }}" class="profile">
            <div class="avatar">
                @if($fotoAdminAda)
                    <img src="{{ $fotoUrl }}" alt="Foto admin">
                @else
                    {{ $inisial }}
                @endif
            </div>

            <div class="profile-info">
                <strong>{{ $namaTampil }}</strong>
                <small>Administrator</small>
            </div>
        </a>
    </div>


    @if(session('success'))
        <div class="success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif


    @if($errors->any())
        <div class="error-message">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul style="padding-left:18px;margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="columns">

        <!-- KOLOM KIRI -->
        <section class="main-feed">

            <!-- KARTU PROFIL -->
            <section class="panel">

                <div class="profile-cover">
                    <i class="fa-solid fa-sparkles cover-icon"></i>
                </div>

                <div class="profile-content">

                    <div class="profile-top">

                        <div class="profile-picture" id="profilePicture">
                            @if($fotoAdminAda)
                                <img src="{{ $fotoUrl }}" alt="Foto profil admin">
                            @else
                                {{ $inisial }}
                            @endif
                        </div>

                        <div class="profile-actions">
                            <a href="{{ route('admin.profil-admin') }}" class="button">
                                <i class="fa-solid fa-arrow-left"></i>
                                Kembali ke Profil
                            </a>
                        </div>

                    </div>

                    <div class="identity">
                        <h1 id="nameHeading">{{ old('nama', $namaTampil) }}</h1>

                        <span class="username" id="emailHeading">
                            {{ old('email', $me->email) }}
                        </span>

                        <p class="bio" id="bioPreview">
                            Administrator Ruang Karya. Mengelola platform dan memastikan pengalaman terbaik bagi para kreator.
                        </p>

                        <span class="creator-label">
                            <i class="fa-solid fa-shield-halved"></i>
                            Administrator Ruang Karya
                        </span>
                    </div>

                </div>
            </section>


            <!-- FORM EDIT PROFIL -->
            <section class="edit-section" id="edit-profil">

                <div class="section-heading">
                    <h2>Edit Profil Admin</h2>
                    <p>
                        Perbarui informasi akun administrator dan kelola keamanan akunmu di Ruang Karya.
                    </p>
                </div>


                <form class="edit-form"
                      action="{{ route('admin.pengaturan-profil.update') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <h3 class="form-title">Informasi Akun</h3>

                    <p class="form-subtitle">
                        Sesuaikan informasi yang digunakan pada akun administrator.
                    </p>


                    <!-- FOTO PROFIL -->
                    <div class="photo-section">

                        <div class="photo-preview" id="photoPreview">
                            @if($fotoAdminAda)
                                <img src="{{ $fotoUrl }}" alt="Foto profil">
                            @else
                                {{ $inisial }}
                            @endif
                        </div>

                        <div class="photo-info">

                            <h3 id="previewName">{{ $namaTampil }}</h3>

                            <p>
                                Gunakan foto yang mewakili identitas administrator.
                                Format JPG, PNG, atau WEBP, maksimal 2 MB.
                            </p>

                            <label for="foto_profile" class="photo-button">
                                <i class="fa-solid fa-camera"></i>
                                Ganti Foto Profil
                            </label>

                            <input
                                type="file"
                                id="foto_profile"
                                name="foto_profile"
                                class="file-input"
                                accept="image/jpeg,image/png,image/webp">

                            <span class="file-name" id="fileName">
                                Belum memilih foto baru
                            </span>

                            @error('foto_profile')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>


                    <!-- NAMA -->
                    <div class="form-group">

                        <label for="nama">Nama Administrator</label>

                        <p class="field-description">
                            Nama yang digunakan pada akun administrator.
                        </p>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $me->nama) }}"
                            placeholder="Masukkan nama administrator"
                            maxlength="255"
                            required>

                        @error('nama')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">Alamat Email</label>

                        <p class="field-description">
                            Gunakan alamat email yang masih aktif.
                        </p>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $me->email) }}"
                            placeholder="nama@email.com"
                            maxlength="255"
                            required>

                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- PASSWORD -->
                    <h3 class="form-title" style="margin-top:30px;">
                        Keamanan Akun
                    </h3>

                    <p class="form-subtitle">
                        Isi bagian password hanya jika ingin mengganti password akun administrator.
                    </p>


                    <div class="form-group">

                        <label for="password_lama">Password Lama</label>

                        <p class="field-description">
                            Masukkan password saat ini untuk mengonfirmasi perubahan password.
                        </p>

                        <input
                            type="password"
                            id="password_lama"
                            name="password_lama"
                            placeholder="Masukkan password lama"
                            autocomplete="current-password">

                        @error('password_lama')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="password">Password Baru</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password baru"
                            autocomplete="new-password">

                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="password_confirmation">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password">

                    </div>


                    <!-- TOMBOL -->
                    <div class="form-footer">

                        <p class="footer-note">
                            Perubahan informasi akun akan diterapkan setelah kamu menyimpannya.
                        </p>

                        <div class="form-actions">

                            <a href="{{ route('admin.profil-admin') }}" class="button">
                                Batal
                            </a>

                            <button type="submit" class="button button-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </form>

            </section>

        </section>


        <!-- KOLOM KANAN -->
        <aside class="right-panel">

            <!-- PREVIEW ADMIN -->
            <section class="right-card account-preview">

                <div class="right-heading">
                    <h3>Profil Administrator</h3>
                </div>

                <div class="preview-avatar" id="rightAvatar">
                    @if($fotoAdminAda)
                        <img src="{{ $fotoUrl }}" alt="Foto admin">
                    @else
                        {{ $inisial }}
                    @endif
                </div>

                <h3 id="rightName">{{ $namaTampil }}</h3>

                <p id="rightEmail">{{ $me->email }}</p>

                <div class="right-divider"></div>

                <div class="account-detail">
                    <div class="detail-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div class="detail-text">
                        <small>Jabatan</small>
                        <strong>Administrator</strong>
                    </div>
                </div>

                <div class="account-detail">
                    <div class="detail-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <div class="detail-text">
                        <small>Bergabung Sejak</small>
                        <strong>
                            {{ $me->tanggal_daftar ? \Carbon\Carbon::parse($me->tanggal_daftar)->format('d M Y') : '-' }}
                        </strong>
                    </div>
                </div>

            </section>


            <!-- INFORMASI -->
            <section class="right-card">

                <div class="right-heading">
                    <h3>
                        <i class="fa-solid fa-circle-info" style="color:var(--maroon);margin-right:6px;"></i>
                        Informasi Akun
                    </h3>
                </div>

                <div class="account-detail">
                    <div class="detail-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div class="detail-text">
                        <small>Email Administrator</small>
                        <strong>{{ $me->email }}</strong>
                    </div>
                </div>

                <div class="account-detail">
                    <div class="detail-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div class="detail-text">
                        <small>Status Akun</small>
                        <strong>Administrator Aktif</strong>
                    </div>
                </div>

            </section>


            <!-- QUOTE -->
            <section class="right-card quote">

                <div class="quote-mark">“</div>

                <p>
                    Mengelola ruang, mendukung kreativitas, dan menjaga setiap cerita tetap hidup.
                </p>

                <small>— Ruang Karya</small>

            </section>

        </aside>

    </div>

</main>


<!-- MOBILE NAVIGATION -->
<nav class="mobile-bottom">

    <a href="{{ route('admin.beranda') }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('admin.dashboard') }}">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.profil-admin') }}" class="active">
        <i class="fa-solid fa-user"></i>
        <span>Profil</span>
    </a>

    <a href="{{ route('admin.laporan') }}">
        <i class="fa-solid fa-file-lines"></i>
        <span>Laporan</span>
    </a>

</nav>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // PREVIEW FOTO PROFIL
    const fotoInput = document.getElementById('foto_profile');
    const photoPreview = document.getElementById('photoPreview');
    const profilePicture = document.getElementById('profilePicture');
    const rightAvatar = document.getElementById('rightAvatar');
    const fileName = document.getElementById('fileName');

    if (fotoInput) {
        fotoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            fileName.textContent = file.name;

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                this.value = '';
                fileName.textContent = 'Belum memilih foto baru';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                [photoPreview, profilePicture, rightAvatar].forEach(function (element) {

                    if (element) {

                        element.innerHTML = '';

                        const image = document.createElement('img');

                        image.src = event.target.result;
                        image.alt = 'Pratinjau foto profil';

                        element.appendChild(image);
                    }

                });

            };

            reader.readAsDataURL(file);

        });
    }


    // PREVIEW NAMA
    const namaInput = document.getElementById('nama');

    function updateNama() {

        const nama = namaInput.value || 'Administrator';

        const nameHeading = document.getElementById('nameHeading');
        const previewName = document.getElementById('previewName');
        const rightName = document.getElementById('rightName');

        if (nameHeading) nameHeading.textContent = nama;
        if (previewName) previewName.textContent = nama;
        if (rightName) rightName.textContent = nama;

    }

    if (namaInput) {
        namaInput.addEventListener('input', updateNama);
    }


    // PREVIEW EMAIL
    const emailInput = document.getElementById('email');

    function updateEmail() {

        const email = emailInput.value;

        const emailHeading = document.getElementById('emailHeading');
        const rightEmail = document.getElementById('rightEmail');

        if (emailHeading) emailHeading.textContent = email;
        if (rightEmail) rightEmail.textContent = email;

    }

    if (emailInput) {
        emailInput.addEventListener('input', updateEmail);
    }

});
</script>

</body>
</html>
