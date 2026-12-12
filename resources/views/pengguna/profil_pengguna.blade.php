<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Kreator | Ruang Karya</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --maroon: #8e1c1c;
    --maroon-dark: #893a3a;
    --pink: #fff0f0;
    --background: #fcfafb;
    --white: #ffffff;
    --text: #30252b;
    --muted: #8b7e85;
    --border: #eee6e9;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    background: var(--background);
    padding-bottom: 0;
}

a { color: inherit; text-decoration: none; }
button, input { font: inherit; }
button, a { -webkit-tap-highlight-color: transparent; }
button { cursor: pointer; }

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

.nav-link i { width: 18px; text-align: center; font-size: 16px; }

.nav-link:hover,
.nav-link.active {
    color: var(--maroon);
    background: var(--pink);
}

.nav-link.active { font-weight: 700; }

/* DROPDOWN */
.create-wrap { position: relative; }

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

.create-button:hover { background: var(--maroon-dark); }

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

.create-menu.show { display: block; }

.create-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 10px;
    border-radius: 8px;
    font-size: 13px;
}

.create-option i { width: 19px; color: var(--maroon); }
.create-option:hover { background: var(--pink); }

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

.user-mini:hover { background: var(--pink); }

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

.user-details { min-width: 0; }
.user-details strong { display: block; font-size: 12px; overflow-wrap: anywhere; }
.user-details small { display: block; color: var(--muted); margin-top: 4px; font-size: 10px; }

/* HALAMAN */
.page { margin-left: 240px; padding: 25px 28px; }

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 24px;
}

.search {
    display: flex;
    align-items: center;
    gap: 10px;
    width: min(430px, 65%);
    padding: 12px 14px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 11px;
    color: var(--muted);
}

.search input {
    min-width: 0;
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    font-size: 13px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    padding: 5px 8px;
    border-radius: 12px;
    transition: .2s;
}

.profile:hover { background: var(--pink); }
.profile strong { display: block; font-size: 12px; }
.profile small { display: block; margin-top: 3px; color: var(--muted); font-size: 10px; }

.columns {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 265px;
    align-items: start;
    gap: 25px;
}

.main-feed, .right-panel { min-width: 0; }

/* PESAN */
.success, .error-message {
    padding: 12px 15px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 12px;
}

.success { background: #e8f4ea; color: #285a37; }
.error-message { background: #fff0f0; color: #a3213d; }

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

/* PROFIL */
.profile-cover {
    height: 130px;
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    background:
        radial-gradient(circle at 85% 10%, #f6c6c6 0, transparent 25%),
        radial-gradient(circle at 12% 100%, #f6c6c6 0, transparent 30%),
        linear-gradient(120deg, #f6c6c6, #ffffff);
}

.cover-icon {
    position: absolute;
    right: 25px;
    top: 25px;
    color: var(--maroon);
    font-size: 36px;
    transform: rotate(10deg);
}

.profile-content { padding: 0 8px 5px; }

.profile-top {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: -42px;
    position: relative;
}

.profile-picture {
    display: grid;
    place-items: center;
    flex: 0 0 100px;
    width: 100px;
    height: 100px;
    overflow: hidden;
    border: 5px solid white;
    border-radius: 50%;
    background: var(--pink);
    color: var(--maroon);
    font-family: 'Playfair Display', serif;
    font-size: 34px;
    font-weight: 700;
    box-shadow: 0 3px 16px #49203415;
}

.profile-picture img { width: 100%; height: 100%; object-fit: cover; }

.profile-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    padding-bottom: 5px;
}

.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 13px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: white;
    color: var(--maroon);
    font-size: 11px;
    font-weight: 700;
    transition: .2s;
}

.button:hover { background: var(--pink); }

.button-primary {
    background: var(--maroon);
    border-color: var(--maroon);
    color: white;
}

.button-primary:hover { background: var(--maroon-dark); color: white; }

.identity { margin-top: 15px; }

.identity h1 {
    font-family: 'Playfair Display', serif;
    font-size: 27px;
    overflow-wrap: anywhere;
}

.username { display: block; margin-top: 4px; font-size: 12px; color: var(--muted); }

.bio {
    margin-top: 11px;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.8;
}

.creator-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 10px;
    padding: 7px 10px;
    background: var(--pink);
    color: var(--maroon);
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

/* DROPDOWN PROFIL */
.profile-create-wrap { position: relative; margin: 0; }

.profile-create-wrap .create-menu {
    top: calc(100% + 7px);
    bottom: auto;
    left: auto;
    right: 0;
    width: 190px;
}

.profile-create-wrap .button { white-space: nowrap; cursor: pointer; }

/* STATISTIK */
.stats {
    display: flex;
    flex-wrap: wrap;
    gap: 28px;
    padding-top: 21px;
    margin-top: 20px;
    border-top: 1px solid var(--border);
}

.stat { display: flex; align-items: baseline; gap: 6px; }

.stat strong { color: var(--maroon); font-size: 18px; }
.stat span { color: var(--muted); font-size: 11px; }

.stat-click {
    padding: 0;
    border: 0;
    background: transparent;
    cursor: pointer;
}

.stat-click strong,
.stat-click span {
    transition: color .2s;
}

.stat-click:hover strong,
.stat-click:hover span {
    color: var(--maroon-dark);
}

.stat-click:hover span { text-decoration: underline; }

/* POPUP FOLLOWERS DAN FOLLOWING */
.follow-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(35, 22, 27, .48);
    backdrop-filter: blur(3px);
}

.follow-modal.show { display: flex; }

.follow-modal-content {
    width: 100%;
    max-width: 430px;
    max-height: min(600px, 85vh);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: white;
    border-radius: 16px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, .18);
    animation: modalMasuk .2s ease;
}

@keyframes modalMasuk {
    from { opacity: 0; transform: translateY(12px) scale(.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.follow-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 20px;
    border-bottom: 1px solid var(--border);
}

.follow-modal-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 19px;
    color: var(--text);
}

.follow-modal-close {
    display: grid;
    place-items: center;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 50%;
    background: #f8f3f5;
    color: var(--muted);
    font-size: 15px;
    transition: .2s;
}

.follow-modal-close:hover {
    background: var(--pink);
    color: var(--maroon);
}

.follow-modal-body {
    overflow-y: auto;
    padding: 8px 18px 16px;
}

.follow-user {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 2px;
    border-bottom: 1px solid #f2edf0;
}

.follow-user:last-child { border-bottom: 0; }

.follow-user-link {
    display: flex;
    align-items: center;
    flex: 1;
    min-width: 0;
    gap: 12px;
}

.follow-user-link:hover .follow-user-info strong { color: var(--maroon); }

.follow-user-avatar {
    display: grid;
    place-items: center;
    flex: 0 0 45px;
    width: 45px;
    height: 45px;
    overflow: hidden;
    border-radius: 50%;
    background: var(--pink);
    color: var(--maroon);
    font-family: 'Playfair Display', serif;
    font-size: 17px;
    font-weight: 700;
}

.follow-user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.follow-user-info { min-width: 0; flex: 1; }

.follow-user-info strong {
    display: block;
    color: var(--text);
    font-size: 13px;
    overflow-wrap: anywhere;
}

.follow-user-info span {
    display: block;
    margin-top: 4px;
    color: var(--muted);
    font-size: 11px;
    overflow-wrap: anywhere;
}

.follow-user-action { flex-shrink: 0; }

.follow-action-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 105px;
    padding: 8px 11px;
    border: 1px solid var(--maroon);
    border-radius: 8px;
    background: var(--maroon);
    color: white;
    font-size: 10px;
    font-weight: 700;
    transition: .2s;
}

.follow-action-button:hover { background: var(--maroon-dark); }

.follow-action-button.following {
    background: white;
    color: var(--maroon);
    border-color: var(--border);
}

.follow-action-button.following:hover { background: var(--pink); }

.follow-empty {
    padding: 35px 15px;
    text-align: center;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.8;
}

.follow-empty i {
    display: block;
    margin-bottom: 12px;
    color: #c8a4b1;
    font-size: 30px;
}

/* GALERI */
.gallery-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 28px 0 15px;
}

.gallery-heading h2 { font-family: 'Playfair Display', serif; font-size: 23px; }
.gallery-heading span { display: block; color: var(--muted); font-size: 11px; margin-top: 5px; }

/* TAB */
.profile-tabs {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 28px;
    overflow-x: auto;
    margin: 10px 0 20px;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    scrollbar-width: thin;
}

.profile-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-shrink: 0;
    padding: 16px 3px 14px;
    border: 0;
    border-bottom: 2px solid transparent;
    color: var(--muted);
    background: transparent;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    transition: .2s;
}

.profile-tab i { font-size: 13px; }
.profile-tab:hover { color: var(--maroon); }

.profile-tab.active {
    color: var(--maroon);
    border-bottom-color: var(--maroon);
}

.tab-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    border-radius: 20px;
    background: var(--pink);
    color: var(--maroon);
    font-size: 9px;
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

.work-card:first-child { padding-top: 10px; }
.work-card:hover { background: #fff8fa; }

.work-info {
    flex: 1;
    min-width: 0;
    padding: 0;
    order: 1;
}

/* TAG KATEGORI DAN GENRE */
.work-tags {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 10px;
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 20px;
    background: #f9e9ed;
    color: var(--maroon);
    font-size: 10px;
    font-weight: 700;
}

.genre-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border: 1px solid #ead9df;
    border-radius: 20px;
    background: white;
    color: #80616e;
    font-size: 10px;
    font-weight: 600;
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

.read-more:hover { color: var(--maroon-dark); }

.work-stats {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    margin-top: 14px;
    color: var(--muted);
    font-size: 12px;
}

.work-stats form { display: inline-flex; margin: 0; }

.work-stats .action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #82747c;
    font-size: 12px;
    line-height: 1;
    text-decoration: none;
    cursor: pointer;
    transition: color .2s ease;
}

.work-stats .action-btn:hover { color: #e60023; }
.work-stats .action-btn i { font-size: 14px; transition: transform .2s ease; }
.work-stats .action-btn.is-active { color: #e60023; }
.work-stats .action-btn:active i { transform: scale(1.2); }

.work-stats > span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* GAMBAR DI SEBELAH KANAN */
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

.work-card.puisi-card:first-child { padding-top: 18px; }

.work-card.puisi-card:hover {
    background: #ffffff;
    border-color: #d9cfd3;
    box-shadow: 0 5px 16px rgba(0, 0, 0, 0.06);
}

.puisi-card .work-info { width: 100%; padding: 0; }

.puisi-card .work-info h3 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    margin-bottom: 10px;
}

.puisi-card .work-info p {
    font-family: 'Playfair Display', serif;
    font-size: 14px;
    line-height: 1.9;
    color: #655861;
    -webkit-line-clamp: 3;
}

.puisi-card .tag {
    background: #ffffff;
    border: 1px solid var(--border);
    color: var(--maroon);
}

.puisi-card .genre-tag { background: #fffafa; }
.puisi-card .work-author { margin-top: 12px; }

/* KARYA KOSONG */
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

.empty h3 { color: var(--text); margin: 9px 0; font-size: 16px; }

/* PAGINATION */
.pagination { margin-top: 22px; font-size: 12px; }

/* PANEL KANAN */
.right-panel { min-width: 0; }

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
    margin-bottom: 17px;
}

.right-heading h3 { font-size: 14px; }
.right-heading span { color: var(--muted); font-size: 10px; }
.account-preview { text-align: center; }

.preview-avatar {
    display: grid;
    place-items: center;
    width: 68px;
    height: 68px;
    overflow: hidden;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: var(--pink);
    color: var(--maroon);
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
}

.preview-avatar img { width: 100%; height: 100%; object-fit: cover; }
.account-preview h3 { font-size: 13px; overflow-wrap: anywhere; }
.account-preview p { margin-top: 5px; color: var(--muted); font-size: 10px; }

.right-divider { height: 1px; margin: 17px 0; background: var(--border); }

.account-detail { display: flex; align-items: flex-start; gap: 10px; margin-top: 14px; }

.detail-icon {
    display: grid;
    place-items: center;
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: var(--pink);
    color: var(--maroon);
    font-size: 13px;
}

.detail-text small { display: block; color: var(--muted); font-size: 10px; }
.detail-text strong { display: block; margin-top: 4px; font-size: 11px; overflow-wrap: anywhere; }

.category-list { display: flex; flex-wrap: wrap; gap: 7px; }

.category-chip {
    display: inline-block;
    border: 1px solid var(--border);
    background: #fff;
    padding: 7px 9px;
    border-radius: 20px;
    color: #6f6069;
    font-size: 10px;
}

.category-chip:hover { background: var(--pink); }
.quote { background: var(--pink); border-color: transparent; }
.quote-mark { color: #b67891; font-family: Georgia, serif; font-size: 33px; line-height: 1; }

.quote p {
    margin: 8px 0 12px;
    color: #78465a;
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    line-height: 1.7;
}

.quote small { color: #8b6575; font-size: 10px; }

/* MOBILE */
.mobile-bottom { display: none; }
.mobile-header { display: none; }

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

.mobile-create-wrap { position: relative; display: flex; justify-content: center; align-items: center; }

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

.mobile-create-menu.show { display: block; }

.mobile-create-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 10px;
    border-radius: 8px;
    color: var(--text);
    font-size: 13px;
}

.mobile-create-menu a i { width: 19px; color: var(--maroon); }
.mobile-create-menu a:hover { background: var(--pink); }

/* TABLET */
@media (max-width: 1120px) {
    .sidebar { width: 195px; }
    .page { margin-left: 195px; padding: 22px; }
    .columns { grid-template-columns: minmax(0, 1fr) 235px; gap: 16px; }

    .work-image, .work-placeholder, .work-image-link {
        flex-basis: 150px;
        width: 150px;
    }

    .work-image-link .work-image { height: 115px; }
}

@media (max-width: 850px) {
    .columns { grid-template-columns: minmax(0, 1fr); }

    .right-panel {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
        gap: 12px;
    }

    .right-card { margin: 0; }
}

/* HP */
@media (max-width: 620px) {
    body { padding-bottom: 80px; }

    .page { margin-left: 0; padding: 0 17px 95px; }
    .topbar { margin-bottom: 17px; gap: 8px; }

    .search { flex: 1; width: auto; min-width: 0; padding: 10px; }
    .search input { font-size: 11px; }
    .profile { gap: 5px; padding: 3px; }

    .profile .avatar {
        width: 35px;
        height: 35px;
        flex-basis: 35px;
    }

    .profile-info { display: none; }
    .panel { padding: 15px; }
    .profile-cover { height: 110px; }

    .profile-picture {
        flex-basis: 82px;
        width: 82px;
        height: 82px;
        font-size: 28px;
    }

    .identity h1 { font-size: 24px; }
    .profile-actions .button { padding: 9px; font-size: 10px; }
    .stats { gap: 18px; }
    .stat strong { font-size: 16px; }
    .right-panel { grid-template-columns: 1fr; }

    .work-card:not(.puisi-card) { gap: 12px; padding: 17px 2px; }
    .work-card:not(.puisi-card) .work-info h3 { font-size: 16px; }

    .work-card:not(.puisi-card) .work-info p {
        font-size: 11px;
        line-height: 1.5;
        -webkit-line-clamp: 2;
    }

    .work-card:not(.puisi-card) .work-image,
    .work-card:not(.puisi-card) .work-placeholder,
    .work-card:not(.puisi-card) .work-image-link {
        flex-basis: 105px;
        width: 105px;
        height: 95px;
    }

    .work-card:not(.puisi-card) .work-image-link .work-image { height: 95px; }
    .work-card:not(.puisi-card) .work-placeholder { font-size: 25px; }

    .work-card:not(.puisi-card) .work-info .tag,
    .work-card:not(.puisi-card) .work-info .genre-tag {
        font-size: 9px;
        padding: 4px 8px;
        margin-bottom: 6px;
    }

    .work-card:not(.puisi-card) .work-author { font-size: 10px; margin-top: 8px; }
    .work-card:not(.puisi-card) .read-more { font-size: 10px; margin-top: 8px; }

    .work-card.puisi-card { display: block; padding: 15px; margin: 10px 0; }
    .puisi-card .work-info { width: 100%; padding: 0; }
    .puisi-card .work-info h3 { font-size: 18px; }
    .puisi-card .work-info p { font-size: 12px; line-height: 1.8; }
    .puisi-card .work-author { font-size: 10px; margin-top: 12px; }
    .puisi-card .read-more { font-size: 10px; margin-top: 14px; }

    .gallery-heading h2 { font-size: 20px; }
    .gallery-heading span { font-size: 10px; }
    .profile-tabs { justify-content: flex-start; gap: 20px; margin-top: 8px; margin-bottom: 17px; }

    .profile-tab { gap: 6px; padding: 14px 2px 12px; font-size: 10px; }

    .follow-modal {
        padding: 12px;
        align-items: center;
    }

    .follow-modal-content {
        max-height: 80vh;
        border-radius: 14px;
    }

    .follow-modal-header { padding: 15px 16px; }
    .follow-modal-header h2 { font-size: 17px; }
    .follow-modal-body { padding: 7px 14px 12px; }

    .follow-user { gap: 7px; }
    .follow-user-avatar {
        flex-basis: 39px;
        width: 39px;
        height: 39px;
    }

    .follow-action-button {
        min-width: 88px;
        padding: 8px 7px;
        font-size: 9px;
    }
}

/* SIDEBAR DAN NAVIGASI MOBILE */
@media (max-width: 768px) {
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

    .sidebar.show { transform: translateX(0); }

    .page {
        margin-left: 0;
        padding: 0 17px 95px;
    }

    .mobile-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 25;
        height: 62px;
        margin: 0 -17px 15px;
        padding: 0 17px;
        background: white;
        border-bottom: 1px solid var(--border);
    }

    .menu-toggle {
        display: grid;
        place-items: center;
        width: 35px;
        height: 35px;
        border: 0;
        background: transparent;
        color: var(--maroon);
        font-size: 21px;
    }

    .mobile-brand {
        font-family: 'Playfair Display', serif;
        color: var(--maroon);
        font-size: 21px;
        font-weight: 700;
    }

    .mobile-header .avatar {
        width: 35px;
        height: 35px;
        flex: 0 0 35px;
        text-decoration: none;
    }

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
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        border: 0;
        background: transparent;
        color: #6e5c66;
        font-size: 9px;
    }

    .mobile-bottom i { font-size: 17px; }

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

@media (max-width: 380px) {
    .page { padding-left: 12px; padding-right: 12px; }
    .mobile-header { margin-left: -12px; margin-right: -12px; padding-left: 12px; padding-right: 12px; }
    .mobile-brand { font-size: 19px; }
    .profile-actions { gap: 6px; }
    .profile-actions .button { font-size: 9px; padding: 8px; }
    .stats { gap: 13px; }
}
</style>
</head>

<body>

@php
    $me = auth()->user();

    $namaTampil = $pengguna->nama ?: ($pengguna->username ?: 'Kreator');
    $usernameTampil = $pengguna->username ?: 'Kreator';
    $inisial = strtoupper(substr($namaTampil, 0, 1));

    $fotoPenggunaAda = $pengguna->foto_profile
        && $pengguna->foto_profile !== 'default.png'
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengguna->foto_profile);

    $fotoSayaAda = $me->foto_profile
        && $me->foto_profile !== 'default.png'
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($me->foto_profile);

    $jumlahKarya = $jumlahKarya ?? $karyas->total();
    $jumlahCerpen = $jumlahCerpen ?? 0;
    $jumlahPuisi = $jumlahPuisi ?? 0;
    $tabAktif = $tabAktif ?? request('tab', 'semua');

    $followers = $followers ?? 0;
    $following = $following ?? 0;

    $daftarFollowers = $daftarFollowers ?? collect();
    $daftarFollowing = $daftarFollowing ?? collect();

    $urlProfil = $isOwnProfile
        ? route('profil.show')
        : route('profil.user', $pengguna->id_pengguna);

    $tabItems = [
        ['key' => 'semua', 'label' => 'Semua', 'icon' => 'fa-table-cells', 'count' => $jumlahKarya],
        ['key' => 'cerpen', 'label' => 'Cerpen', 'icon' => 'fa-book-open', 'count' => $jumlahCerpen],
        ['key' => 'puisi', 'label' => 'Puisi', 'icon' => 'fa-feather-pointed', 'count' => $jumlahPuisi],
    ];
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

    <a href="{{ route('home') }}#karya-terbaru" class="nav-link">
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
                @if ($fotoSayaAda)
                    <img src="{{ asset('storage/' . $me->foto_profile) }}" alt="Foto profil">
                @else
                    {{ strtoupper(substr($me->nama ?: 'K', 0, 1)) }}
                @endif
            </div>

            <div class="user-details">
                <strong>{{ $me->username ?: $me->nama }}</strong>
                <small>Lihat Profil</small>
            </div>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link"
                    style="width:100%;border:0;background:transparent;cursor:pointer;text-align:left;">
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
    <div class="mobile-header">
        <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="mobile-brand">Ruang Karya</div>

        <a href="{{ route('profil.show') }}" class="avatar">
            @if ($fotoSayaAda)
                <img src="{{ asset('storage/' . $me->foto_profile) }}" alt="Foto profil">
            @else
                {{ strtoupper(substr($me->nama ?: 'K', 0, 1)) }}
            @endif
        </a>
    </div>

    @if (session('success'))
        <div class="success" id="success-message">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="error-message">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="columns">

        <!-- FEED PROFIL -->
        <section class="main-feed">

            <!-- INFORMASI PROFIL -->
            <section class="panel">

                <div class="profile-cover">
                    <i class="fa-solid fa-sparkles cover-icon"></i>
                </div>

                <div class="profile-content">

                    <div class="profile-top">

                        <div class="profile-picture">
                            @if ($fotoPenggunaAda)
                                <img src="{{ asset('storage/' . $pengguna->foto_profile) }}"
                                     alt="Foto profil {{ $namaTampil }}">
                            @else
                                {{ $inisial }}
                            @endif
                        </div>

                        <div class="profile-actions">

                            @if ($isOwnProfile)

                                <div class="create-wrap profile-create-wrap">
                                    <button type="button"
                                            class="button button-primary"
                                            id="profileCreateButton"
                                            aria-expanded="false">
                                        <i class="fa-solid fa-plus"></i>
                                        Buat Karya
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                    <div class="create-menu" id="profileCreateMenu">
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

                                <a href="{{ route('profil.edit') }}" class="button">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit Profil
                                </a>

                            @else

                                @if ($isFollowing)
                                    <form action="{{ route('profil.unfollow', $pengguna->id_pengguna) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="button">
                                            <i class="fa-solid fa-user-check"></i>
                                            Mengikuti
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('profil.follow', $pengguna->id_pengguna) }}" method="POST">
                                        @csrf

                                        <button type="submit" class="button button-primary">
                                            <i class="fa-solid fa-user-plus"></i>
                                            {{ $isFollowedBy ? 'Ikuti balik' : 'Ikuti' }}
                                        </button>
                                    </form>
                                @endif
                            @endif

                        </div>
                    </div>

                    <div class="identity">
                        <h1>{{ $namaTampil }}</h1>
                        <span class="username">{{ $usernameTampil }}</span>

                        <p class="bio">
                            {{ $pengguna->bio ?: 'Kreator di Ruang Karya. Tempat berbagi puisi, cerpen, dan cerita dari imajinasi.' }}
                        </p>

                        <span class="creator-label">
                            <i class="fa-solid fa-palette"></i>
                            Kreator Ruang Karya
                        </span>
                    </div>

                    <!-- STATISTIK PROFIL -->
                    <div class="stats">

                        <div class="stat">
                            <strong>{{ $jumlahKarya }}</strong>
                            <span>Karya</span>
                        </div>

                        <button type="button"
                                class="stat stat-click"
                                data-follow-modal="followersModal">
                            <strong>{{ $followers }}</strong>
                            <span>Followers</span>
                        </button>

                        <button type="button"
                                class="stat stat-click"
                                data-follow-modal="followingModal">
                            <strong>{{ $following }}</strong>
                            <span>Following</span>
                        </button>

                    </div>

                </div>
            </section>

            <!-- GALERI KARYA -->
            <section id="karya-saya">

                <div class="gallery-heading">
                    <div>
                        <h2>{{ $isOwnProfile ? 'Karya Saya' : 'Karya Kreator' }}</h2>
                        <span>{{ $jumlahKarya }} karya diterbitkan</span>
                    </div>
                </div>

                <!-- TAB KATEGORI -->
                <nav class="profile-tabs" aria-label="Kategori karya">
                    @foreach ($tabItems as $tab)
                        <a
                            href="{{ $urlProfil }}?tab={{ $tab['key'] }}#karya-saya"
                            class="profile-tab {{ $tabAktif === $tab['key'] ? 'active' : '' }}"
                            @if ($tabAktif === $tab['key']) aria-current="page" @endif
                        >
                            <i class="fa-solid {{ $tab['icon'] }}"></i>
                            <span>{{ $tab['label'] }}</span>
                            <span class="tab-count">{{ $tab['count'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <!-- DAFTAR KARYA -->
                <div class="work-grid">

                    @forelse ($karyas as $karya)

                        @php
                            $karya->loadMissing(['kategori', 'genre']);

                            $kategori = $karya->kategori;
                            $genre = $karya->genre;

                            $namaKategori = $kategori?->nama_kategori
                                ?? $karya->nama_kategori
                                ?? 'Tanpa kategori';

                            $namaGenre = $genre?->nama_genre
                                ?? $karya->nama_genre
                                ?? null;

                            $namaGenre = is_string($namaGenre) && trim($namaGenre) !== ''
                                ? trim($namaGenre)
                                : null;

                            $isPuisi = str_contains(
                                strtolower($namaKategori),
                                'puisi'
                            );

                            $fileKaryaTersedia = $karya->file_karya
                                && \Illuminate\Support\Facades\Storage::disk('public')
                                    ->exists($karya->file_karya);
                        @endphp

                        <article class="work-card {{ $isPuisi ? 'puisi-card' : '' }}">

                            <div class="work-info">

                                <div class="work-tags">

                                    <span class="tag">
                                        <i class="fa-solid fa-bookmark"></i>
                                        {{ $namaKategori }}
                                    </span>

                                    @if ($namaGenre)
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
                                    <i class="fa-regular fa-calendar"></i>

                                    {{ $karya->tanggal_upload
                                        ? \Illuminate\Support\Carbon::parse($karya->tanggal_upload)->format('d M Y')
                                        : 'Tanggal tidak tersedia' }}
                                </div>

                                <a class="read-more" href="{{ route('karya.show', $karya) }}">
                                    Lihat karya
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                                <!-- LIKE, KOMENTAR, SIMPAN -->
                                <div class="work-stats">

                                    <form action="{{ route('karya.like', $karya->id_karya) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                                class="action-btn {{ $karya->sudah_dilike ? 'is-active' : '' }}"
                                                title="{{ $karya->sudah_dilike ? 'Batalkan suka' : 'Suka karya' }}"
                                                aria-label="{{ $karya->sudah_dilike ? 'Batalkan suka' : 'Suka karya' }}">

                                            <i class="{{ $karya->sudah_dilike
                                                ? 'fa-solid fa-heart'
                                                : 'fa-regular fa-heart' }}"></i>

                                            <span>{{ $karya->likes_count ?? 0 }}</span>
                                        </button>
                                    </form>

                                    <a class="action-btn"
                                       href="{{ route('karya.show', $karya) }}#komentar"
                                       title="Jumlah komentar">

                                        <i class="fa-regular fa-comment"></i>
                                        <span>{{ $karya->komentar_count ?? 0 }}</span>
                                    </a>

                                    <form action="{{ route('karya.favorit', $karya->id_karya) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                                class="action-btn {{ $karya->sudah_disimpan ? 'is-active' : '' }}"
                                                title="{{ $karya->sudah_disimpan ? 'Hapus dari simpanan' : 'Simpan karya' }}"
                                                aria-label="{{ $karya->sudah_disimpan ? 'Hapus dari simpanan' : 'Simpan karya' }}">

                                            <i class="{{ $karya->sudah_disimpan
                                                ? 'fa-solid fa-bookmark'
                                                : 'fa-regular fa-bookmark' }}"></i>

                                            <span>{{ $karya->favorits_count ?? 0 }}</span>
                                        </button>
                                    </form>

                                </div>
                            </div>

                            @if (!$isPuisi)

                                @if ($fileKaryaTersedia)
                                    <a href="{{ route('karya.show', $karya) }}" class="work-image-link">
                                        <img
                                            class="work-image"
                                            src="{{ asset('storage/' . $karya->file_karya) }}"
                                            alt="{{ $karya->judul }}"
                                            loading="lazy"
                                        >
                                    </a>
                                @else
                                    <a href="{{ route('karya.show', $karya) }}" class="work-placeholder">
                                        <i class="fa-regular fa-image"></i>
                                    </a>
                                @endif

                            @endif

                        </article>

                    @empty

                        <div class="empty">
                            <i class="fa-regular fa-images"
                               style="font-size:29px;color:#8e1c1c;"></i>

                            <h3>
                                @switch($tabAktif)
                                    @case('cerpen')
                                        Belum Ada Cerpen
                                        @break
                                    @case('puisi')
                                        Belum Ada Puisi
                                        @break
                                    @default
                                        Belum Ada Karya
                                @endswitch
                            </h3>

                            <p>
                                @if ($isOwnProfile)
                                    Karya dalam kategori ini akan muncul di sini setelah kamu menerbitkannya.
                                @else
                                    Kreator ini belum memiliki karya dalam kategori tersebut.
                                @endif
                            </p>
                        </div>

                    @endforelse

                </div>

                <div class="pagination">
                    {{ $karyas->links() }}
                </div>

            </section>
        </section>

        <!-- PANEL KANAN -->
        <aside class="right-panel">

            <section class="right-card account-preview">

                <div class="right-heading">
                    <h3>Profil Kreator</h3>
                </div>

                <div class="preview-avatar">
                    @if ($fotoPenggunaAda)
                        <img src="{{ asset('storage/' . $pengguna->foto_profile) }}" alt="Foto profil">
                    @else
                        {{ $inisial }}
                    @endif
                </div>

                <h3>{{ $namaTampil }}</h3>
                <p>{{ $usernameTampil }}</p>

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
                    <a href="{{ route('home') }}#karya-terbaru" class="category-chip">Fantasi</a>
                    <a href="{{ route('home') }}#karya-terbaru" class="category-chip">Cerpen</a>
                    <a href="{{ route('home') }}#karya-terbaru" class="category-chip">Puisi</a>
                </div>

            </section>

            <section class="right-card quote">
                <div class="quote-mark">“</div>

                <p>
                    Setiap karya memiliki cerita. Setiap cerita
                    layak menemukan pembacanya.
                </p>

                <small>— Ruang Karya</small>
            </section>

            @if ($isOwnProfile)
                <section class="right-card">
                    <h3 style="font-family:'Playfair Display',serif;font-size:18px;margin-bottom:8px;">
                        Punya ide baru?
                    </h3>

                    <p style="color:var(--muted);font-size:11px;line-height:1.8;margin-bottom:14px;">
                        Tambahkan karya baru ke galeri profilmu.
                    </p>
                </section>
            @endif

        </aside>

    </div>
</main>

<!-- POPUP FOLLOWERS -->
<div class="follow-modal"
     id="followersModal"
     aria-hidden="true"
     role="dialog"
     aria-modal="true"
     aria-labelledby="followersTitle">

    <div class="follow-modal-content">

        <div class="follow-modal-header">
            <h2 id="followersTitle">Followers · {{ $followers }}</h2>

            <button type="button"
                    class="follow-modal-close"
                    data-close-modal
                    aria-label="Tutup popup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="follow-modal-body">

            @forelse ($daftarFollowers as $akun)

                @php
                    $fotoAkunAda = $akun->foto_profile
                        && $akun->foto_profile !== 'default.png'
                        && \Illuminate\Support\Facades\Storage::disk('public')->exists($akun->foto_profile);

                    $namaAkun = $akun->nama ?: ($akun->username ?: 'Kreator');
                    $inisialAkun = strtoupper(substr($namaAkun, 0, 1));
                @endphp

                <div class="follow-user">

                    <a href="{{ route('profil.user', $akun->id_pengguna) }}"
                       class="follow-user-link">

                        <div class="follow-user-avatar">
                            @if ($fotoAkunAda)
                                <img src="{{ asset('storage/' . $akun->foto_profile) }}"
                                     alt="Foto {{ $namaAkun }}">
                            @else
                                {{ $inisialAkun }}
                            @endif
                        </div>

                        <div class="follow-user-info">
                            <strong>{{ $namaAkun }}</strong>
                            <span>{{ '@' . ($akun->username ?: 'kreator') }}</span>
                        </div>

                    </a>

                    @if ((int) $akun->id_pengguna !== (int) $me->id_pengguna)

                        <div class="follow-user-action">

                            @if ($akun->is_following)

                                <form action="{{ route('profil.unfollow', $akun->id_pengguna) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="follow-action-button following">
                                        <i class="fa-solid fa-user-check"></i>
                                        Mengikuti
                                    </button>
                                </form>

                            @else

                                <form action="{{ route('profil.follow', $akun->id_pengguna) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="follow-action-button">
                                        <i class="fa-solid fa-user-plus"></i>
                                        Ikuti balik
                                    </button>
                                </form>

                            @endif

                        </div>

                    @endif

                </div>

            @empty

                <div class="follow-empty">
                    <i class="fa-solid fa-user-group"></i>
                    <p>Belum ada yang mengikuti akun ini.</p>
                </div>

            @endforelse

        </div>
    </div>
</div>

<!-- POPUP FOLLOWING -->
<div class="follow-modal"
     id="followingModal"
     aria-hidden="true"
     role="dialog"
     aria-modal="true"
     aria-labelledby="followingTitle">

    <div class="follow-modal-content">

        <div class="follow-modal-header">
            <h2 id="followingTitle">Following · {{ $following }}</h2>

            <button type="button"
                    class="follow-modal-close"
                    data-close-modal
                    aria-label="Tutup popup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="follow-modal-body">

            @forelse ($daftarFollowing as $akun)

                @php
                    $fotoAkunAda = $akun->foto_profile
                        && $akun->foto_profile !== 'default.png'
                        && \Illuminate\Support\Facades\Storage::disk('public')->exists($akun->foto_profile);

                    $namaAkun = $akun->nama ?: ($akun->username ?: 'Kreator');
                    $inisialAkun = strtoupper(substr($namaAkun, 0, 1));
                @endphp

                <div class="follow-user">

                    <a href="{{ route('profil.user', $akun->id_pengguna) }}"
                       class="follow-user-link">

                        <div class="follow-user-avatar">
                            @if ($fotoAkunAda)
                                <img src="{{ asset('storage/' . $akun->foto_profile) }}"
                                     alt="Foto {{ $namaAkun }}">
                            @else
                                {{ $inisialAkun }}
                            @endif
                        </div>

                        <div class="follow-user-info">
                            <strong>{{ $namaAkun }}</strong>
                            <span>{{ '@' . ($akun->username ?: 'kreator') }}</span>
                        </div>

                    </a>

                    @if ((int) $akun->id_pengguna !== (int) $me->id_pengguna)

                        <div class="follow-user-action">

                            @if ($akun->is_following)

                                <form action="{{ route('profil.unfollow', $akun->id_pengguna) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="follow-action-button following">
                                        <i class="fa-solid fa-user-check"></i>
                                        Mengikuti
                                    </button>
                                </form>

                            @else

                                <form action="{{ route('profil.follow', $akun->id_pengguna) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="follow-action-button">
                                        <i class="fa-solid fa-user-plus"></i>
                                        Ikuti
                                    </button>
                                </form>

                            @endif

                        </div>

                    @endif

                </div>

            @empty

                <div class="follow-empty">
                    <i class="fa-solid fa-user-plus"></i>
                    <p>Akun ini belum mengikuti siapa pun.</p>
                </div>

            @endforelse

        </div>
    </div>
</div>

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
        <button type="button" id="mobileCreateButton" aria-expanded="false">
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

/* DROPDOWN */
function aturDropdown(tombolId, menuId) {
    const tombol = document.getElementById(tombolId);
    const menu = document.getElementById(menuId);

    if (!tombol || !menu) return;

    tombol.addEventListener('click', function(event) {
        event.preventDefault();
        event.stopPropagation();

        const terbuka = menu.classList.toggle('show');
        tombol.setAttribute('aria-expanded', String(terbuka));
    });

    document.addEventListener('click', function(event) {
        if (!menu.contains(event.target) && !tombol.contains(event.target)) {
            menu.classList.remove('show');
            tombol.setAttribute('aria-expanded', 'false');
        }
    });
}

aturDropdown('createButton', 'createMenu');
aturDropdown('profileCreateButton', 'profileCreateMenu');
aturDropdown('mobileCreateButton', 'mobileCreateMenu');

/* POPUP FOLLOWERS DAN FOLLOWING */
const tombolPopupFollow = document.querySelectorAll('[data-follow-modal]');
const semuaPopupFollow = document.querySelectorAll('.follow-modal');

function bukaPopupFollow(id) {
    const popup = document.getElementById(id);

    if (!popup) return;

    semuaPopupFollow.forEach(function(modal) {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    });

    popup.classList.add('show');
    popup.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    const tombolTutup = popup.querySelector('[data-close-modal]');

    if (tombolTutup) {
        tombolTutup.focus();
    }
}

function tutupPopupFollow(popup) {
    popup.classList.remove('show');
    popup.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

tombolPopupFollow.forEach(function(tombol) {
    tombol.addEventListener('click', function() {
        bukaPopupFollow(tombol.dataset.followModal);
    });
});

semuaPopupFollow.forEach(function(popup) {
    const tombolTutup = popup.querySelector('[data-close-modal]');

    if (tombolTutup) {
        tombolTutup.addEventListener('click', function() {
            tutupPopupFollow(popup);
        });
    }

    popup.addEventListener('click', function(event) {
        if (event.target === popup) {
            tutupPopupFollow(popup);
        }
    });
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        semuaPopupFollow.forEach(function(popup) {
            if (popup.classList.contains('show')) {
                tutupPopupFollow(popup);
            }
        });

        closeSidebar();
    }
});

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
</script>

</body>
</html>