<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ruang Karya</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --red: #8E1C1C;
    --jam: #B93A3A;
    --soft-red: #D46A6A;
    --cream: #FFF3E6;
    --brown: #CBAA8A;
    --dark: #492525;
    --muted: #8A7772;
    --border: #EDE2D9;
    --white: #FFFFFF;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: var(--white);
    color: var(--dark);
    font-family: 'DM Sans', sans-serif;
}

a {
    text-decoration: none;
    color: inherit;
}

button, input {
    font: inherit;
}

button {
    cursor: pointer;
}

.container {
    width: min(1200px, calc(100% - 64px));
    margin: auto;
}

/* NAVBAR */
.navbar {
    min-height: 75px;
    background: white;
    display: flex;
    align-items: center;
    padding: 12px 4%;
    gap: 25px;
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 1px solid var(--border);
}

.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    flex-shrink: 0;
}

.brand-icon {
    width: 46px;
    height: 46px;
    border: 1px solid var(--red);
    border-radius: 50%;
    display: grid;
    place-items: center;
    color: var(--red);
    font-size: 20px;
}

.brand-name {
    font: 700 23px 'Playfair Display', serif;
    color: var(--red);
}

.brand-sub {
    font-size: 9px;
    color: #927A6A;
    margin-top: 3px;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 23px;
    margin-left: auto;
}

.nav-links a {
    font-size: 11px;
    color: #604B40;
    white-space: nowrap;
}

.nav-links a:hover,
.nav-links a.active {
    color: var(--red);
}

.nav-links a.active {
    border-bottom: 2px solid var(--red);
    padding-bottom: 7px;
}

.nav-search {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid var(--border);
    border-radius: 25px;
    padding: 10px 13px;
    width: 190px;
}

.nav-search input {
    width: 100%;
    min-width: 0;
    border: none;
    outline: none;
    font-size: 10px;
    background: transparent;
}

.nav-search button {
    border: none;
    background: transparent;
    color: var(--red);
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.nav-icon {
    border: none;
    background: transparent;
    color: var(--red);
    font-size: 15px;
}

.btn-nav {
    background: var(--red);
    color: white;
    border: 1px solid var(--red);
    padding: 10px 15px;
    border-radius: 7px;
    font-size: 11px;
}

.btn-nav.secondary {
    background: white;
    color: var(--red);
}

.btn-nav:hover {
    opacity: .85;
}

/* HILANGKAN GARIS KOTAK PADA LOGO */
.brand,
.brand:focus,
.brand:focus-visible,
.brand:active {
    outline: none !important;
    box-shadow: none !important;
    border: none;
    text-decoration: none;
}
/* HERO */
.hero {
    min-height: 390px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    background: linear-gradient(115deg, #8E1C1C, #CBAA8A 65%, #CBAA8A);
    color: var(--cream);
}

.hero-inner {
    width: min(1200px, calc(100% - 64px));
    margin: auto;
    padding: 55px 35px;
    position: relative;
    z-index: 2;
}

.hero-label {
    font-size: 10px;
    letter-spacing: 3px;
    color: #F4D9BB;
    margin-bottom: 14px;
}

.hero h1 {
    font: 700 clamp(38px, 5vw, 53px)/1.12 'Playfair Display', serif;
    max-width: 450px;
}

.hero h1 span {
    color: #F0D6B8;
}

.hero-desc {
    max-width: 400px;
    font-size: 12px;
    line-height: 1.9;
    margin-top: 17px;
    color: #F9EBDD;
}

.hero-buttons {
    display: flex;
    gap: 11px;
    margin-top: 23px;
    flex-wrap: wrap;
}

.btn-hero {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--cream);
    color: var(--red);
    border: 1px solid var(--cream);
    padding: 12px 19px;
    border-radius: 25px;
    font-size: 11px;
    font-weight: 700;
}

.btn-hero.outline {
    background: transparent;
    color: white;
    border-color: #F4D9BB;
}

.btn-hero:hover {
    opacity: .85;
}

/* BUKU */
.hero-art {
    position: absolute;
    right: 12%;
    top: 50%;
    transform: translateY(-50%) rotate(4deg);
    width: 235px;
    height: 245px;
    border-radius: 22px;
    background: #FFF3E6;
    display: grid;
    place-items: center;
    box-shadow: 0 15px 35px #45101055;
}

.book {
    position: relative;
    width: 137px;
    height: 175px;
    background: #8E1C1C;
    border-radius: 5px 12px 12px 5px;
    border-left: 7px solid #CBAA8A;
    box-shadow: 7px 7px 0 #692020;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 15px;
}

.book::before {
    content: "";
    position: absolute;
    left: 10px;
    top: 0;
    height: 100%;
    width: 2px;
    background: #CBAA8A;
}

.book::after {
    content: "✦";
    position: absolute;
    top: 15px;
    right: 16px;
    color: #FFF3E6;
    font-size: 14px;
}

.book-title {
    font: 700 21px/1.3 'Playfair Display', serif;
    color: #FFF3E6;
}

.book-title small {
    display: block;
    font: 9px 'DM Sans', sans-serif;
    letter-spacing: 2px;
    margin-top: 12px;
}

.book-pages {
    position: absolute;
    width: 140px;
    height: 12px;
    background: #EAD7C1;
    bottom: 27px;
    transform: translateX(5px);
    border-radius: 2px 2px 6px 6px;
}

/* SECTION */
.section {
    padding: 40px 0;
}

.section-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.eyebrow {
    color: var(--jam);
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: 700;
    margin-bottom: 8px;
}

.section-heading h2 {
    font: 700 27px 'Playfair Display', serif;
    color: var(--red);
}

.section-heading p {
    color: var(--muted);
    font-size: 11px;
    margin-top: 7px;
}

.see-all {
    color: var(--red);
    font-size: 10px;
    white-space: nowrap;
    background: transparent;
    border: none;
    outline: none;
    padding: 0;
    box-shadow: none;
    cursor: pointer;
}

.see-all:hover {
    color: var(--jam);
}

/* GRID KARYA */
.stories-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 19px;
}

/* KARTU GAMBAR */
.story-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: .2s;
}

.story-card:hover,
.poem-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 24px #49252512;
}

.story-cover {
    height: 145px;
    background-size: cover;
    background-position: center;
}

.story-body {
    padding: 15px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.story-title {
    font: 600 15px 'Playfair Display', serif;
    color: var(--red);
    margin-bottom: 9px;
}

.story-excerpt {
    font-size: 10px;
    line-height: 1.8;
    color: #81746D;
}

.story-author {
    display: flex;
    justify-content: space-between;
    gap: 5px;
    margin-top: auto;
    padding-top: 16px;
    font-size: 9px;
    color: #8A7772;
}

/* KARTU PUISI TANPA GAMBAR */
.poem-card {
    background: #FFFFFF;
    border: 1px solid var(--border);
    border-radius: 10px;
    min-height: 235px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: .2s;
}

.poem-card::before {
    content: "";
    display: block;
    width: 100%;
    height: 5px;
    background: var(--red);
}

.poem-body {
    background: #FFFFFF;
    padding: 20px 17px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.poem-mark {
    color: var(--brown);
    font-size: 19px;
    margin-bottom: 12px;
}

.poem-card .story-title {
    font-size: 17px;
    line-height: 1.4;
}

.poem-card .story-excerpt {
    font-size: 11px;
    line-height: 1.9;
    color: #75635B;
}

.poem-card .story-author {
    border-top: 1px solid var(--border);
    margin-top: auto;
    padding-top: 13px;
}

/* AKSI KARYA */
.story-actions {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 11px 10px;
    border-top: 1px solid var(--border);
}

.story-actions button,
.story-actions a {
    background: transparent;
    border: none;
    color: var(--red);
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.story-actions button:hover,
.story-actions a:hover {
    color: var(--jam);
}

.story-actions i {
    font-size: 13px;
}

.empty-state {
    grid-column: 1 / -1;
    padding: 40px;
    text-align: center;
    border: 1px dashed var(--brown);
    border-radius: 10px;
}

.empty-state i {
    font-size: 30px;
    color: var(--jam);
    margin-bottom: 15px;
}

.empty-state h3 {
    font: 600 22px 'Playfair Display', serif;
    margin-bottom: 9px;
}

.empty-state p {
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 17px;
}

/* AJAKAN MENULIS */
.write-banner {
    margin: 0 0 40px;
    min-height: 165px;
    display: grid;
    grid-template-columns: 28% 1fr;
    border-radius: 10px;
    overflow: hidden;
    background: #FFF3E6;
    border: 1px solid #E9D5C1;
}

.write-photo {
    background: linear-gradient(140deg, #8E1C1C, #B93A3A);
    display: grid;
    place-items: center;
}

.write-content {
    padding: 25px;
}

.write-content h2 {
    font: 700 23px 'Playfair Display', serif;
    color: var(--red);
    margin-bottom: 9px;
}

.write-content p {
    font-size: 11px;
    line-height: 1.8;
    color: #76645A;
    margin-bottom: 15px;
}

/* FOOTER */
.footer {
    background: #6F1919;
    color: white;
    padding: 30px 0 20px;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.3fr .9fr 1fr 1fr;
    gap: 35px;
    padding-bottom: 25px;
}

.footer .brand-name {
    color: white;
    font-size: 20px;
}

.footer .brand-icon {
    color: white;
    border-color: #D9BDA1;
}

.footer .brand-sub {
    color: #E2C8AD;
}

.footer-about p {
    font-size: 10px;
    line-height: 1.8;
    color: #E6D3C1;
    margin-top: 15px;
}

.footer h4 {
    font-size: 11px;
    margin: 4px 0 15px;
}

.footer-links a {
    display: block;
    font-size: 10px;
    color: #E6D3C1;
    margin-bottom: 11px;
}

.footer-links a:hover {
    color: white;
}

.socials {
    display: flex;
    gap: 9px;
}

.socials a {
    width: 27px;
    height: 27px;
    border: 1px solid #CBAA8A;
    border-radius: 50%;
    display: grid;
    place-items: center;
}

.copyright {
    text-align: right;
    color: #D9BDA1;
    font-size: 9px;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: #321010AA;
    backdrop-filter: blur(5px);
    align-items: center;
    justify-content: center;
    padding: 16px;
}

.modal.show {
    display: flex;
}

.modal-box {
    background: white;
    border-radius: 14px;
    width: 100%;
    max-width: 410px;
    padding: 30px;
    position: relative;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px #0004;
}

.close-modal {
    position: absolute;
    right: 16px;
    top: 12px;
    border: none;
    background: none;
    font-size: 27px;
    color: var(--red);
}

.modal-logo {
    font: 700 24px 'Playfair Display', serif;
    color: var(--red);
    margin-bottom: 23px;
}

.modal-box h2 {
    font: 700 27px 'Playfair Display', serif;
    color: var(--red);
    margin-bottom: 7px;
}

.modal-desc {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.7;
    margin-bottom: 20px;
}

.modal-box label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    margin: 14px 0 7px;
}

.modal-box input {
    width: 100%;
    border: 1px solid var(--border);
    border-radius: 7px;
    padding: 12px;
    outline: none;
    font-size: 12px;
}

.modal-box input:focus {
    border-color: var(--red);
}

/* TOMBOL MATA PASSWORD */
.password-wrapper {
    position: relative;
    width: 100%;
}

.modal-box .password-wrapper input {
    padding-right: 42px;
}

.toggle-password {
    position: absolute;
    right: 13px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: var(--muted);
    font-size: 14px;
    padding: 5px;
    cursor: pointer;
}

.toggle-password:hover {
    color: var(--red);
}

.submit-auth {
    width: 100%;
    border: none;
    border-radius: 7px;
    background: var(--red);
    color: white;
    padding: 13px;
    margin-top: 21px;
    font-size: 12px;
    font-weight: 700;
}

.switch-auth {
    text-align: center;
    color: var(--muted);
    font-size: 11px;
    margin-top: 19px;
}

.switch-auth button {
    border: none;
    background: none;
    color: var(--red);
    font-weight: 700;
}

.error-box {
    background: #F8E7DF;
    color: var(--red);
    padding: 12px;
    border-radius: 7px;
    font-size: 11px;
    margin-bottom: 12px;
}

/* RESPONSIVE */
@media(max-width: 1050px) {
    .navbar {
        flex-wrap: wrap;
        gap: 14px;
    }

    .nav-links {
        order: 3;
        width: 100%;
        justify-content: center;
    }

    .nav-search {
        margin-left: auto;
    }

    .stories-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 650px) {
    .container,
    .hero-inner {
        width: calc(100% - 32px);
    }

    .navbar {
        padding: 12px 16px;
    }

    .brand-name {
        font-size: 20px;
    }

    .nav-links {
        gap: 16px;
        overflow-x: auto;
        justify-content: flex-start;
        padding: 5px 0;
    }

    .nav-search {
        width: 100%;
        order: 4;
    }

    .nav-icon {
        display: none;
    }

    .hero {
        min-height: 460px;
    }

    .hero-inner {
        padding: 35px 5px;
    }

    .hero h1 {
        font-size: 39px;
    }

    .hero-art {
        width: 145px;
        height: 150px;
        right: 8%;
        top: auto;
        bottom: 18px;
        transform: none;
    }

    .book {
        width: 88px;
        height: 112px;
        padding: 10px;
    }

    .book-title {
        font-size: 14px;
    }

    .book-title small {
        font-size: 7px;
        margin-top: 6px;
    }

    .book-pages {
        width: 90px;
        height: 10px;
        bottom: 17px;
    }

    .stories-grid {
        grid-template-columns: 1fr;
    }

    .story-cover {
        height: 170px;
    }

    .poem-card {
        min-height: 210px;
    }

    .write-banner {
        grid-template-columns: 1fr;
    }

    .write-photo {
        height: 100px;
    }

    .footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .copyright {
        text-align: left;
        line-height: 1.8;
    }

    .modal-box {
        padding: 26px 21px;
    }
}
</style>
</head>

<body>

<header class="navbar">
    <a href="{{ url('/') }}" class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-feather-pointed"></i>
        </div>
        <div>
            <div class="brand-name">Ruang Karya</div>
            <div class="brand-sub">Galeri Digital Cerita & Tulisan</div>
        </div>
    </a>

    <nav class="nav-links">
        <a class="active" href="{{ url('/') }}">Beranda</a>
        <a href="#terpopuler">Terpopuler</a>
        <a href="#puisi">Puisi</a>
        <a href="#cerpen">Cerpen</a>
        <a href="{{ url('/jelajahi') }}">Jelajahi</a>

        @guest
            <a href="#" onclick="bukaModal('login');return false;">Unggah <i class="fa-solid fa-circle-plus"></i></a>
        @else
            <a href="{{ url('/karya/cerita/create') }}">Unggah <i class="fa-solid fa-circle-plus"></i></a>
        @endguest
    </nav>

    <div class="nav-actions">
        @guest
            <button class="btn-nav secondary" onclick="bukaModal('login')">Masuk</button>
            <button class="btn-nav" onclick="bukaModal('register')">Daftar</button>
        @else
            <a class="btn-nav" href="{{ url('/karya/cerita/create') }}">Tulis Karya +</a>
        @endguest
    </div>
</header>

<section class="hero">
    <div class="hero-inner">
        <div class="hero-label">SELAMAT DATANG DI RUANG KARYA</div>

        <h1>Setiap kata<br>punya <span>makna</span></h1>

        <p class="hero-desc">
            Temukan cerita, puisi, dan berbagai tulisan menarik
            dari para kreator. Baca, simpan, dan bagikan
            inspirasimu melalui kata-kata.
        </p>

        <div class="hero-buttons">
            <a href="#terpopuler" class="btn-hero">
                <i class="fa-solid fa-book-open"></i>
                Jelajahi Tulisan
            </a>

            @guest
                <button class="btn-hero outline" onclick="bukaModal('login')">
                    <i class="fa-solid fa-pen"></i>
                    Mulai Menulis
                </button>
            @else
                <a href="{{ url('/karya/cerita/create') }}" class="btn-hero outline">
                    <i class="fa-solid fa-pen"></i>
                    Mulai Menulis
                </a>
            @endguest
        </div>
    </div>

    <div class="hero-art">
        <div class="book">
            <div class="book-title">
                Temukan<br>Karya
                <small>RUANG KARYA</small>
            </div>
        </div>
        <div class="book-pages"></div>
    </div>
</section>

<main class="container">

    {{-- KARYA TERPOPULER --}}
    <section class="section" id="terpopuler">
        <div class="section-heading">
            <div>
                <div class="eyebrow">KARYA PILIHAN</div>
                <h2>Karya Terpopuler</h2>
                <p>Karya yang paling banyak disukai oleh pembaca Ruang Karya.</p>
            </div>

            @guest
                <button type="button" class="see-all" onclick="bukaModal('login')">
                    Lihat selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            @else
                <a href="{{ url('/jelajahi') }}" class="see-all">
                    Lihat selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endguest
        </div>

        <div class="stories-grid">
            @forelse (($terpopuler ?? collect()) as $karya)
                <article class="story-card"
                    data-judul="{{ strtolower($karya->judul ?? '') }}"
                    data-penulis="{{ strtolower($karya->nama_pencipta ?? '') }}">

                    <div class="story-cover"
                        style="
                            background-image: url('{{ $karya->file_karya ? asset('storage/' . $karya->file_karya) : '' }}');
                            background-color: #FFF3E6;
                        ">
                    </div>

                    <div class="story-body">
                        <h3 class="story-title">{{ $karya->judul }}</h3>

                        <p class="story-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags($karya->deskripsi ?? ''), 135) }}
                        </p>

                        <div class="story-author">
                            <span>
                                <i class="fa-regular fa-user"></i>
                                {{ $karya->nama_pencipta ?? 'Penulis' }}
                            </span>

                            <span>
                                {{ $karya->tanggal_upload ? \Illuminate\Support\Carbon::parse($karya->tanggal_upload)->format('d M Y') : '' }}
                            </span>
                        </div>
                    </div>

                    <div class="story-actions">
                        @guest
                            <button type="button" onclick="bukaModal('login')" title="Like">
                                <i class="fa-regular fa-heart"></i>
                                {{ $karya->likes_count ?? 0 }}
                            </button>
                            <button type="button" onclick="bukaModal('login')" title="Komentar">
                                <i class="fa-regular fa-comment"></i>
                                {{ $karya->komentar_count ?? 0 }}
                            </button>
                            <button type="button" onclick="bukaModal('login')" title="Simpan">
                                <i class="fa-regular fa-bookmark"></i>
                                {{ $karya->favorits_count ?? 0 }}
                            </button>
                        @else
                            <a href="{{ url('/karya/' . $karya->id_karya) }}" title="Lihat karya">
                                <i class="fa-regular fa-eye"></i> Lihat
                            </a>
                            <span><i class="fa-regular fa-heart"></i> {{ $karya->likes_count ?? 0 }}</span>
                            <span><i class="fa-regular fa-comment"></i> {{ $karya->komentar_count ?? 0 }}</span>
                            <span><i class="fa-regular fa-bookmark"></i> {{ $karya->favorits_count ?? 0 }}</span>
                        @endguest
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fa-solid fa-heart"></i>
                    <h3>Belum Ada Karya Terpopuler</h3>
                    <p>Belum ada karya yang dapat ditampilkan.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- BAGIAN PUISI TANPA GAMBAR --}}
    <section class="section" id="puisi">
        <div class="section-heading">
            <div>
                <div class="eyebrow">RUANG EKSPRESI</div>
                <h2>Puisi</h2>
                <p>Rangkaian kata yang menyampaikan perasaan dan makna.</p>
            </div>

            @guest
                <button type="button" class="see-all" onclick="bukaModal('login')">
                    Lihat selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            @else
                <a href="{{ url('/jelajahi') }}" class="see-all">
                    Lihat selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endguest
        </div>

        <div class="stories-grid">
            @forelse (($puisis ?? collect()) as $karya)
                <article class="poem-card"
                    data-judul="{{ strtolower($karya->judul ?? '') }}"
                    data-penulis="{{ strtolower($karya->nama_pencipta ?? '') }}">

                    <div class="poem-body">
                        <div class="poem-mark">
                            <i class="fa-solid fa-quote-left"></i>
                        </div>

                        <h3 class="story-title">{{ $karya->judul }}</h3>

                        <p class="story-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags($karya->deskripsi ?? ''), 180) }}
                        </p>

                        <div class="story-author">
                            <span>
                                <i class="fa-regular fa-user"></i>
                                {{ $karya->nama_pencipta ?? 'Penulis' }}
                            </span>

                            <span>
                                {{ $karya->tanggal_upload ? \Illuminate\Support\Carbon::parse($karya->tanggal_upload)->format('d M Y') : '' }}
                            </span>
                        </div>
                    </div>

                    <div class="story-actions">
                        @guest
                            <button type="button" onclick="bukaModal('login')" title="Like">
                                <i class="fa-regular fa-heart"></i>
                                {{ $karya->likes_count ?? 0 }}
                            </button>
                            <button type="button" onclick="bukaModal('login')" title="Komentar">
                                <i class="fa-regular fa-comment"></i>
                                {{ $karya->komentar_count ?? 0 }}
                            </button>
                            <button type="button" onclick="bukaModal('login')" title="Simpan">
                                <i class="fa-regular fa-bookmark"></i>
                                {{ $karya->favorits_count ?? 0 }}
                            </button>
                        @else
                            <a href="{{ url('/karya/' . $karya->id_karya) }}" title="Lihat puisi">
                                <i class="fa-regular fa-eye"></i> Lihat
                            </a>
                            <span><i class="fa-regular fa-heart"></i> {{ $karya->likes_count ?? 0 }}</span>
                            <span><i class="fa-regular fa-comment"></i> {{ $karya->komentar_count ?? 0 }}</span>
                            <span><i class="fa-regular fa-bookmark"></i> {{ $karya->favorits_count ?? 0 }}</span>
                        @endguest
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fa-solid fa-feather-pointed"></i>
                    <h3>Belum Ada Puisi</h3>
                    <p>Belum ada karya puisi yang diterbitkan.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- BAGIAN CERPEN --}}
    <section class="section" id="cerpen">
        <div class="section-heading">
            <div>
                <div class="eyebrow">RUANG CERITA</div>
                <h2>Cerpen</h2>
                <p>Temukan kisah menarik dari para penulis Ruang Karya.</p>
            </div>

            @guest
                <button type="button" class="see-all" onclick="bukaModal('login')">
                    Lihat selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            @else
                <a href="{{ url('/jelajahi') }}" class="see-all">
                    Lihat selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endguest
        </div>

        <div class="stories-grid">
            @forelse (($cerpens ?? collect()) as $karya)
                <article class="story-card"
                    data-judul="{{ strtolower($karya->judul ?? '') }}"
                    data-penulis="{{ strtolower($karya->nama_pencipta ?? '') }}">

                    <div class="story-cover"
                        style="
                            background-image: url('{{ $karya->file_karya ? asset('storage/' . $karya->file_karya) : '' }}');
                            background-color: #FFF3E6;
                        ">
                    </div>

                    <div class="story-body">
                        <h3 class="story-title">{{ $karya->judul }}</h3>

                        <p class="story-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags($karya->deskripsi ?? ''), 135) }}
                        </p>

                        <div class="story-author">
                            <span>
                                <i class="fa-regular fa-user"></i>
                                {{ $karya->nama_pencipta ?? 'Penulis' }}
                            </span>

                            <span>
                                {{ $karya->tanggal_upload ? \Illuminate\Support\Carbon::parse($karya->tanggal_upload)->format('d M Y') : '' }}
                            </span>
                        </div>
                    </div>

                    <div class="story-actions">
                        @guest
                            <button type="button" onclick="bukaModal('login')" title="Like">
                                <i class="fa-regular fa-heart"></i>
                                {{ $karya->likes_count ?? 0 }}
                            </button>
                            <button type="button" onclick="bukaModal('login')" title="Komentar">
                                <i class="fa-regular fa-comment"></i>
                                {{ $karya->komentar_count ?? 0 }}
                            </button>
                            <button type="button" onclick="bukaModal('login')" title="Simpan">
                                <i class="fa-regular fa-bookmark"></i>
                                {{ $karya->favorits_count ?? 0 }}
                            </button>
                        @else
                            <a href="{{ url('/karya/' . $karya->id_karya) }}" title="Lihat cerpen">
                                <i class="fa-regular fa-eye"></i> Lihat
                            </a>
                            <span><i class="fa-regular fa-heart"></i> {{ $karya->likes_count ?? 0 }}</span>
                            <span><i class="fa-regular fa-comment"></i> {{ $karya->komentar_count ?? 0 }}</span>
                            <span><i class="fa-regular fa-bookmark"></i> {{ $karya->favorits_count ?? 0 }}</span>
                        @endguest
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>Belum Ada Cerpen</h3>
                    <p>Belum ada karya cerpen yang diterbitkan.</p>
                </div>
            @endforelse
        </div>
    </section>
    
    {{-- AJAKAN MENULIS --}}
    <section class="write-banner">
        <div class="write-photo">
            <i class="fa-solid fa-feather-pointed" style="font-size:45px;color:#FFF3E6"></i>
        </div>

        <div class="write-content">
            <h2>Punya Cerita untuk Dibagikan?</h2>

            <p>
                Setiap orang punya cerita dan setiap kata punya makna.
                Bagikan karya terbaikmu bersama komunitas Ruang Karya.
            </p>

            @guest
                <button class="btn-nav" onclick="bukaModal('login')">
                    Mulai Menulis <i class="fa-solid fa-arrow-right"></i>
                </button>
            @else
                <a href="{{ url('/karya/cerita/create') }}" class="btn-nav">
                    Mulai Menulis <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endguest
        </div>
    </section>

</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            <div class="footer-about">
                <div class="brand">
                    <div class="brand-icon">
                        <i class="fa-solid fa-feather-pointed"></i>
                    </div>

                    <div>
                        <div class="brand-name">Ruang Karya</div>
                        <div class="brand-sub">Galeri Digital Cerita & Tulisan</div>
                    </div>
                </div>

                <p>
                    Ruang untuk kata-kata, cerita, dan imajinasi.
                    Bagikan tulisanmu dan temukan kisah dari penulis lainnya.
                </p>
            </div>

            <div class="footer-links">
                <h4>Navigasi</h4>
                <a href="{{ url('/') }}">Beranda</a>
                <a href="#terpopuler">Terpopuler</a>
                <a href="#puisi">Puisi</a>
                <a href="#cerpen">Cerpen</a>
                <a href="{{ url('/jelajahi') }}">Jelajahi</a>
            </div>

            <div class="footer-links">
                <h4>Komunitas</h4>

                @guest
                    <a href="#" onclick="bukaModal('login');return false;">Masuk</a>
                    <a href="#" onclick="bukaModal('register');return false;">Daftar</a>
                @else
                    <a href="{{ url('/karya/cerita/create') }}">Buat Tulisan</a>
                @endguest

                <a href="#puisi">Panduan</a>
            </div>

            <div class="footer-links">
                <h4>Ikuti Kami</h4>

                <div class="socials">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

        </div>

        <div class="copyright">
            © {{ date('Y') }} Ruang Karya. Semua hak cipta dilindungi.
        </div>
    </div>
</footer>

{{-- MODAL LOGIN DAN DAFTAR --}}
<div class="modal" id="authModal" onclick="klikLuar(event)">
    <div class="modal-box">

        <button class="close-modal" onclick="tutupModal()">&times;</button>

        <div class="modal-logo">Ruang Karya</div>

        {{-- FORM LOGIN --}}
        <div id="loginForm">
            <h2>Selamat Datang!</h2>
            <p class="modal-desc">Masuk dan lanjutkan perjalanan menulismu.</p>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <label>Username atau Email</label>
                <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username atau email"
                    required
                >

                <label>Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="loginPassword"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('loginPassword', 'loginEye')"
                        aria-label="Tampilkan password"
                        title="Lihat password"
                    >
                        <i class="fa-solid fa-eye" id="loginEye"></i>
                    </button>
                </div>

                <button class="submit-auth" type="submit">
                    Masuk ke Ruang Karya
                </button>
            </form>

            <p class="switch-auth">
                Belum punya akun?
                <button type="button" onclick="bukaModal('register')">
                    Daftar sekarang
                </button>
            </p>
        </div>

        {{-- FORM REGISTER --}}
        <div id="registerForm" style="display:none">
            <h2>Buat Akun Baru</h2>
            <p class="modal-desc">Bergabung dan bagikan cerita yang kamu punya.</p>

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <label>Nama</label>
                <input type="text" name="nama" placeholder="Nama lengkap" required>

                <label>Username</label>
                <input type="text" name="username" placeholder="Buat username" required>

                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>

                <label>Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="registerPassword"
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('registerPassword', 'registerEye')"
                        aria-label="Tampilkan password"
                        title="Lihat password"
                    >
                        <i class="fa-solid fa-eye" id="registerEye"></i>
                    </button>
                </div>

                <label>Konfirmasi Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="registerPasswordConfirmation"
                        placeholder="Ulangi password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('registerPasswordConfirmation', 'registerConfirmationEye')"
                        aria-label="Tampilkan konfirmasi password"
                        title="Lihat password"
                    >
                        <i class="fa-solid fa-eye" id="registerConfirmationEye"></i>
                    </button>
                </div>

                <button class="submit-auth" type="submit">
                    Daftar Sekarang
                </button>
            </form>

            <p class="switch-auth">
                Sudah punya akun?
                <button type="button" onclick="bukaModal('login')">
                    Masuk di sini
                </button>
            </p>
        </div>

    </div>
</div>

<script>
/* FUNGSI LIHAT PASSWORD */
function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);

    if (!passwordInput || !eyeIcon) {
        return;
    }

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';

        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';

        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
}

/* BUKA MODAL */
function bukaModal(jenis) {
    document.getElementById('authModal').classList.add('show');

    document.getElementById('loginForm').style.display =
        jenis === 'login' ? 'block' : 'none';

    document.getElementById('registerForm').style.display =
        jenis === 'register' ? 'block' : 'none';

    document.body.style.overflow = 'hidden';
}

/* TUTUP MODAL */
function tutupModal() {
    document.getElementById('authModal').classList.remove('show');
    document.body.style.overflow = '';
}

/* KLIK DI LUAR MODAL */
function klikLuar(event) {
    if (event.target.id === 'authModal') {
        tutupModal();
    }
}

/* TUTUP DENGAN TOMBOL ESC */
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupModal();
    }
});

/* JIKA LOGIN GAGAL, MODAL LOGIN DIBUKA KEMBALI */
@if ($errors->any())
    bukaModal('login');
@endif
</script>

</body>
</html>