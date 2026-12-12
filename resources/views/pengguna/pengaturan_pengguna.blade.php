<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profil | Ruang Karya</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --maroon: #8e1c1c;
    --maroon-dark: #b93a3a;
    --pink: #fff0f0;
    --background:#fcfafb;
    --white:#fff;
    --text:#30252b;
    --muted:#8b7e85;
    --border:#eee6e9;
}

* { box-sizing:border-box; margin:0; padding:0; }
html { scroll-behavior:smooth; }
body { font-family:'DM Sans',sans-serif; color:var(--text); background:var(--background); }
a { color:inherit; text-decoration:none; }
button,input,textarea { font:inherit; }
button { cursor:pointer; }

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
    transition:transform .3s ease;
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

.nav-link:hover,.nav-link.active {
    color:var(--maroon);
    background:var(--pink);
}

.nav-link.active { font-weight:700; }

.create-wrap { position:relative; }

.create-button {
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    width:100%;
    padding:13px 10px;
    border:0;
    border-radius:10px;
    color:white;
    background:var(--maroon);
    font-weight:700;
    font-size:13px;
}

.create-button:hover { background:var(--maroon-dark); }
.create-button .fa-chevron-down { margin-left:auto; }

.create-menu {
    display:none;
    position:absolute;
    z-index:1000;
    bottom:calc(100% + 10px);
    left:0;
    width:100%;
    padding:7px;
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    box-shadow:0 12px 30px #36232b17;
}

.create-menu.show { display:block; }

.create-option {
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 10px;
    border-radius:8px;
    font-size:13px;
}

.create-option i {
    width:19px;
    color:var(--maroon);
}

.create-option:hover { background:var(--pink); }

.sidebar-footer {
    margin-top:auto;
    border-top:1px solid var(--border);
    padding-top:15px;
}

.user-mini {
    display:flex;
    gap:10px;
    align-items:center;
    padding:10px 5px 15px;
    border-radius:10px;
}

.user-mini:hover { background:var(--pink); }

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
    border-radius:50%;
}

.user-details { min-width:0; }

.user-details strong {
    display:block;
    font-size:12px;
    overflow-wrap:anywhere;
}

.user-details small {
    display:block;
    color:var(--muted);
    margin-top:4px;
    font-size:10px;
}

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

.search {
    display:flex;
    align-items:center;
    gap:10px;
    width:min(430px,65%);
    padding:12px 14px;
    background:white;
    border:1px solid var(--border);
    border-radius:11px;
    color:var(--muted);
}

.search input {
    min-width:0;
    width:100%;
    border:0;
    outline:none;
    background:transparent;
    font-size:13px;
    color:var(--text);
}

.profile {
    display:flex;
    align-items:center;
    gap:10px;
    flex-shrink:0;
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

.stats {
    display:flex;
    flex-wrap:wrap;
    gap:28px;
    padding-top:21px;
    margin-top:20px;
    border-top:1px solid var(--border);
}

.stat {
    display:flex;
    align-items:baseline;
    gap:6px;
}

.stat strong {
    color:var(--maroon);
    font-size:18px;
}

.stat span {
    color:var(--muted);
    font-size:11px;
}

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

.form-group input,.form-group textarea {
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

.form-group input:focus,.form-group textarea:focus {
    border-color:var(--maroon);
    box-shadow:0 0 0 3px #722f430b;
}

.form-group textarea {
    min-height:115px;
    resize:vertical;
    line-height:1.8;
}

.bio-meta {
    display:flex;
    justify-content:space-between;
    gap:10px;
    margin-top:7px;
}

.field-hint,.bio-counter {
    color:var(--muted);
    font-size:10px;
    line-height:1.7;
}

.bio-counter { white-space:nowrap; }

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

.category-list {
    display:flex;
    flex-wrap:wrap;
    gap:7px;
}

.category-chip {
    display:inline-block;
    border:1px solid var(--border);
    background:#fff;
    padding:7px 9px;
    border-radius:20px;
    color:#6f6069;
    font-size:10px;
}

.category-chip:hover { background:var(--pink); }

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

.mobile-bottom { display:none; }

.mobile-create-wrap {
    position:relative;
    display:flex;
    justify-content:center;
    align-items:center;
}

.mobile-create-menu {
    display:none;
    position:absolute;
    bottom:calc(100% + 12px);
    left:50%;
    transform:translateX(-50%);
    width:170px;
    padding:8px;
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    box-shadow:0 8px 25px #36232b20;
    z-index:200;
}

.mobile-create-menu.show { display:block; }

.mobile-bottom .mobile-create-menu a {
    display:flex;
    align-items:center;
    gap:12px;
    width:100%;
    padding:12px;
    border-radius:8px;
    color:#655861;
    font-size:13px;
}

.mobile-bottom .mobile-create-menu a i {
    width:18px;
    font-size:16px;
    color:var(--maroon);
}

.mobile-create-menu a:hover { background:var(--pink); }

.overlay {
    display:none;
    position:fixed;
    inset:0;
    background:rgba(30,15,20,.4);
    opacity:0;
    visibility:hidden;
    z-index:39;
    transition:opacity .3s ease, visibility .3s ease;
}

.overlay.show {
    opacity:1;
    visibility:visible;
}

.mobile-header { display:none; }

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

/* Tampilan mobile */
@media(max-width:768px) {
    .sidebar {
        display:flex;
        position:fixed;
        top:0;
        left:0;
        bottom:0;
        width:260px;
        max-width:85%;
        z-index:40;
        transform:translateX(-100%);
        transition:transform .3s ease;
    }

    .sidebar.show {
        transform:translateX(0);
    }

    .page {
        margin-left:0;
        padding:0 17px 95px;
    }

    .mobile-header {
        display:flex;
        position:sticky;
        top:0;
        z-index:25;
        align-items:center;
        justify-content:space-between;
        height:62px;
        padding:0 17px;
        margin:0 -17px 15px;
        background:white;
        border-bottom:1px solid var(--border);
    }

    .menu-toggle {
        border:0;
        background:transparent;
        color:var(--maroon);
        font-size:21px;
        padding:5px;
    }

    .mobile-brand {
        font-family:'Playfair Display',serif;
        color:var(--maroon);
        font-size:21px;
        font-weight:700;
    }

    .mobile-header .avatar {
        width:35px;
        height:35px;
        flex:0 0 35px;
        text-decoration:none;
    }

    .mobile-bottom {
        display:flex;
        position:fixed;
        bottom:0;
        left:0;
        right:0;
        height:66px;
        background:white;
        border-top:1px solid var(--border);
        justify-content:space-around;
        align-items:center;
        z-index:35;
        padding:5px 3px max(5px,env(safe-area-inset-bottom));
    }

    .mobile-bottom > a,
    .mobile-bottom > .mobile-create-wrap > button {
        display:flex;
        flex:1;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:5px;
        border:0;
        background:transparent;
        color:var(--muted);
        font-size:9px;
    }

    .mobile-bottom i { font-size:17px; }

    .mobile-bottom .plus {
        width:35px;
        height:30px;
        display:grid;
        place-items:center;
        color:white;
        border-radius:8px;
        background:var(--maroon);
        font-size:17px;
    }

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

    .stats { gap:18px; }
    .stat strong { font-size:16px; }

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

    .mobile-create-menu a {
        display:flex;
        align-items:center;
        gap:10px;
        padding:12px 10px;
        border-radius:8px;
        color:var(--text);
        font-size:13px;
    }

    .mobile-create-menu a i {
        width:19px;
        color:var(--maroon);
    }

    .mobile-create-menu a:hover {
        background:var(--pink);
    }
}

@media(max-width:480px) {
    .profile-top {
        align-items:flex-end;
        gap:8px;
    }

    .profile-actions .button {
        padding:8px 10px;
        font-size:10px;
    }

    .stats { gap:15px; }

    .stat {
        flex-direction:column;
        gap:2px;
    }

    .photo-section { flex-wrap:wrap; }

    .photo-info { width:calc(100% - 75px); }

    .form-actions {
        flex-direction:column;
    }

    .form-actions .button {
        width:100%;
    }

    .bio-meta {
        align-items:flex-start;
        flex-wrap:wrap;
    }
}
</style>
</head>

<body>

@php
    $me = $pengguna;
    $namaTampil = $me->nama ?: ($me->username ?: 'Kreator');
    $usernameTampil = $me->username ?: 'Kreator';
    $inisial = strtoupper(mb_substr($namaTampil, 0, 1));
    $bioAwal = old('bio', $me->bio ?? '');

    $fotoSayaAda = $me->foto_profile
        && $me->foto_profile !== 'default.png'
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($me->foto_profile);

    $fotoUrl = $fotoSayaAda ? asset('storage/' . $me->foto_profile) : null;

    $jumlahKarya = \App\Models\Karya::where('id_pengguna', $me->id_pengguna)->count();
    $followers = \Illuminate\Support\Facades\DB::table('pengikut')->where('id_diikuti', $me->id_pengguna)->count();
    $following = \Illuminate\Support\Facades\DB::table('pengikut')->where('id_pengikut', $me->id_pengguna)->count();
@endphp

<aside class="sidebar" id="sidebar">
    <a href="{{ route('home') }}" class="brand">
        Ruang Karya.
        <small>Galeri Digital Cerita</small>
    </a>

    <div class="nav-title">MENU</div>

    <a href="{{ route('home') }}" class="nav-link">
        <i class="fa-solid fa-house"></i>Beranda
    </a>

    <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fa-solid fa-chart-line"></i>Dashboard
    </a>

    <a href="{{ route('aktivitas') }}" class="nav-link">
        <i class="fa-solid fa-clock-rotate-left"></i>Aktivitas
    </a>

    <a href="{{ route('home') }}#pencarian" class="nav-link">
        <i class="fa-solid fa-magnifying-glass"></i>Jelajahi
    </a>

    <a href="{{ route('library') }}" class="nav-link">
        <i class="fa-solid fa-book-open"></i>Library
    </a>

    <a href="{{ route('karya.draft') }}" class="nav-link">
        <i class="fa-regular fa-file-lines"></i>Draft Saya
    </a>

    <a href="{{ route('karya.saya') }}" class="nav-link">
        <i class="fa-regular fa-folder-open"></i>Karya Saya
    </a>

    <div class="create-wrap">
        <button type="button" class="create-button" id="createButton" aria-expanded="false">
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
                @if($fotoSayaAda)
                    <img src="{{ $fotoUrl }}" alt="Foto profil">
                @else
                    {{ $inisial }}
                @endif
            </div>

            <div class="user-details">
                <strong>{{ $me->username ?: $me->nama }}</strong>
                <small>Lihat Profil</small>
            </div>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>Keluar
            </button>
        </form>
    </div>
</aside>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<main class="page">

    <div class="mobile-header">
        <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="mobile-brand">Ruang Karya</div>

        <a href="{{ route('profil.show') }}" class="avatar">
            @if($fotoSayaAda)
                <img src="{{ $fotoUrl }}" alt="Foto profil">
            @else
                {{ $inisial }}
            @endif
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    <div class="columns">
        <section class="main-feed">

            <section class="panel">
                <div class="profile-cover">
                    <i class="fa-solid fa-sparkles cover-icon"></i>
                </div>

                <div class="profile-content">
                    <div class="profile-top">
                        <div class="profile-picture" id="profilePicture">
                            @if($fotoSayaAda)
                                <img src="{{ $fotoUrl }}" alt="Foto profil {{ $namaTampil }}">
                            @else
                                {{ $inisial }}
                            @endif
                        </div>

                        <div class="profile-actions">
                            <a href="{{ route('profil.show') }}" class="button">
                                <i class="fa-solid fa-arrow-left"></i>
                                Lihat Profil
                            </a>
                        </div>
                    </div>

                    <div class="identity">
                        <h1 id="nameHeading">{{ old('nama', $namaTampil) }}</h1>

                        <span class="username" id="usernameHeading">
                            {{ '@' . old('username', $usernameTampil) }}
                        </span>

                        <p class="bio" id="bioPreview">
                            {{ $bioAwal ?: 'Kreator di Ruang Karya. Tempat berbagi puisi, cerpen, dan cerita dari imajinasi.' }}
                        </p>

                        <span class="creator-label">
                            <i class="fa-solid fa-palette"></i>
                            Kreator Ruang Karya
                        </span>
                    </div>

                    <div class="stats">
                        <div class="stat">
                            <strong>{{ $jumlahKarya }}</strong>
                            <span>Karya</span>
                        </div>

                        <div class="stat">
                            <strong>{{ $followers }}</strong>
                            <span>Followers</span>
                        </div>

                        <div class="stat">
                            <strong>{{ $following }}</strong>
                            <span>Following</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="edit-section" id="edit-profil">
                <div class="section-heading">
                    <h2>Edit Profil</h2>
                    <p>Perbarui informasi profilmu di Ruang Karya. Bio yang kamu simpan akan muncul di halaman profil.</p>
                </div>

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

                <form class="edit-form" action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h3 class="form-title">Informasi Akun</h3>
                    <p class="form-subtitle">Sesuaikan informasi yang akan dilihat oleh pengunjung profilmu.</p>

                    <div class="photo-section">
                        <div class="photo-preview" id="photoPreview">
                            @if($fotoSayaAda)
                                <img src="{{ $fotoUrl }}" alt="Foto profil">
                            @else
                                {{ $inisial }}
                            @endif
                        </div>

                        <div class="photo-info">
                            <h3 id="previewName">{{ old('nama', $namaTampil) }}</h3>

                            <p>Gunakan foto yang mewakili dirimu. Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>

                            <label for="foto_profile" class="photo-button">
                                <i class="fa-solid fa-camera"></i>
                                Ganti Foto Profil
                            </label>

                            <input type="file" id="foto_profile" name="foto_profile" class="file-input" accept="image/jpeg,image/png,image/webp">

                            <span class="file-name" id="fileName">Belum memilih foto baru</span>

                            @error('foto_profile')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <p class="field-description">Nama yang ditampilkan di halaman profilmu.</p>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $me->nama) }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="100"
                            required
                        >

                        @error('nama')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <p class="field-description">Username yang digunakan untuk mengenali akunmu.</p>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username', $me->username) }}"
                            placeholder="Masukkan username"
                            maxlength="50"
                            required
                        >

                        @error('username')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="bio">Bio</label>
                        <p class="field-description">Ceritakan tentang dirimu, minat, atau karya yang kamu sukai.</p>

                        <textarea
                            id="bio"
                            name="bio"
                            maxlength="500"
                            placeholder="Tuliskan bio singkat tentang dirimu..."
                        >{{ $bioAwal }}</textarea>

                        <div class="bio-meta">
                            <p class="field-hint">Bio akan muncul pada halaman profilmu.</p>

                            <span class="bio-counter">
                                <span id="bioCount">{{ mb_strlen($bioAwal) }}</span>/500
                            </span>
                        </div>

                        @error('bio')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <p class="field-description">Gunakan alamat email yang masih aktif.</p>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $me->email) }}"
                            placeholder="nama@email.com"
                            maxlength="100"
                            required
                        >

                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-footer">
                        <p class="footer-note">Perubahan akan diterapkan setelah kamu menyimpannya.</p>

                        <div class="form-actions">
                            <a href="{{ route('profil.show') }}" class="button">Batal</a>

                            <button type="submit" class="button button-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </section>

        <aside class="right-panel">

            <section class="right-card account-preview">
                <div class="right-heading">
                    <h3>Profil Kreator</h3>
                </div>

                <div class="preview-avatar" id="rightAvatar">
                    @if($fotoSayaAda)
                        <img src="{{ $fotoUrl }}" alt="Foto profil">
                    @else
                        {{ $inisial }}
                    @endif
                </div>

                <h3 id="rightName">{{ old('nama', $namaTampil) }}</h3>
                <p id="rightUsername">{{ '@' . old('username', $usernameTampil) }}</p>

                <div class="right-divider"></div>

                <div class="account-detail">
                    <div class="detail-icon">
                        <i class="fa-solid fa-palette"></i>
                    </div>

                    <div class="detail-text">
                        <small>Identitas</small>
                        <strong>Kreator Ruang Karya</strong>
                    </div>
                </div>

                <div class="account-detail">
                    <div class="detail-icon">
                        <i class="fa-regular fa-images"></i>
                    </div>

                    <div class="detail-text">
                        <small>Total Karya</small>
                        <strong>{{ $jumlahKarya }} karya diterbitkan</strong>
                    </div>
                </div>
            </section>

            <section class="right-card" id="kategori">
                <div class="right-heading">
                    <h3>
                        <i class="fa-solid fa-shapes" style="color:var(--maroon);margin-right:6px;"></i>
                        Kategori Populer
                    </h3>
                </div>

                <div class="category-list">
                    <a href="{{ route('home') }}#karya-terbaru" class="category-chip">Cerpen</a>
                    <a href="{{ route('home') }}#karya-terbaru" class="category-chip">Puisi</a>
                </div>
            </section>

            <section class="right-card quote">
                <div class="quote-mark">“</div>
                <p>Setiap karya memiliki cerita. Setiap cerita layak menemukan pembacanya.</p>
                <small>— Ruang Karya</small>
            </section>

        </aside>
    </div>
</main>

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
        <button type="button" id="mobileCreateButton" aria-expanded="false">
            <i class="fa-solid fa-plus plus"></i>
            <span>Buat Karya</span>
        </button>

        <div class="mobile-create-menu" id="mobileCreateMenu">
            <a href="{{ route('karya.cerita') }}?jenis=cerpen" class="create-option">
                <i class="fa-solid fa-book-open"></i>
                <span>Cerpen</span>
            </a>

            <a href="{{ route('karya.cerita') }}?jenis=puisi" class="create-option">
                <i class="fa-solid fa-feather-pointed"></i>
                <span>Puisi</span>
            </a>
        </div>
    </div>

    <a href="{{ route('aktivitas') }}">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Aktivitas</span>
    </a>

    <a href="{{ route('profil.show') }}">
        <i class="fa-solid fa-user"></i>
        <span>Profil</span>
    </a>
</nav>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}

function closeSidebar() {
    document.getElementById('sidebar').classList.remove('show');
    document.getElementById('overlay').classList.remove('show');
}

document.addEventListener('DOMContentLoaded', function () {

    // Tutup sidebar setelah memilih menu
    document.querySelectorAll('.sidebar .nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });

    // Tutup sidebar ketika ukuran layar kembali ke desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });

    // Dropdown Buat Karya
    const menus = [
        {
            button: document.getElementById('createButton'),
            menu: document.getElementById('createMenu')
        },
        {
            button: document.getElementById('mobileCreateButton'),
            menu: document.getElementById('mobileCreateMenu')
        }
    ];

    menus.forEach(function (item) {
        if (!item.button || !item.menu) return;

        item.button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const sedangTerbuka = item.menu.classList.contains('show');

            menus.forEach(function (menuItem) {
                if (menuItem.menu) {
                    menuItem.menu.classList.remove('show');
                }

                if (menuItem.button) {
                    menuItem.button.setAttribute('aria-expanded', 'false');
                }
            });

            if (!sedangTerbuka) {
                item.menu.classList.add('show');
                item.button.setAttribute('aria-expanded', 'true');
            }
        });

        item.menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    });

    document.addEventListener('click', function () {
        menus.forEach(function (item) {
            if (item.menu) {
                item.menu.classList.remove('show');
            }

            if (item.button) {
                item.button.setAttribute('aria-expanded', 'false');
            }
        });
    });

    // Preview foto profil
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

            if (file.type.startsWith('image/')) {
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
            }
        });
    }

    // Hitung karakter bio
    const bioInput = document.getElementById('bio');
    const bioCount = document.getElementById('bioCount');
    const bioPreview = document.getElementById('bioPreview');

    if (bioInput && bioCount) {
        bioInput.addEventListener('input', function () {
            bioCount.textContent = this.value.length;

            if (bioPreview) {
                bioPreview.textContent = this.value || 'Kreator di Ruang Karya. Tempat berbagi puisi, cerpen, dan cerita dari imajinasi.';
            }
        });
    }

    // Pratinjau nama dan username
    const namaInput = document.getElementById('nama');
    const usernameInput = document.getElementById('username');

    function updateIdentityPreview() {
        const nama = namaInput ? namaInput.value : '';
        const username = usernameInput ? usernameInput.value : '';

        const nameHeading = document.getElementById('nameHeading');
        const previewName = document.getElementById('previewName');
        const rightName = document.getElementById('rightName');
        const usernameHeading = document.getElementById('usernameHeading');
        const rightUsername = document.getElementById('rightUsername');

        if (nameHeading) nameHeading.textContent = nama;
        if (previewName) previewName.textContent = nama;
        if (rightName) rightName.textContent = nama;
        if (usernameHeading) usernameHeading.textContent = '@' + username;
        if (rightUsername) rightUsername.textContent = '@' + username;
    }

    if (namaInput) {
        namaInput.addEventListener('input', updateIdentityPreview);
    }

    if (usernameInput) {
        usernameInput.addEventListener('input', updateIdentityPreview);
    }
});
</script>

</body>
</html>