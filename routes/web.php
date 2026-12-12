
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Karya;
use App\Models\Pengguna;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\JelajahiController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\KaryaSayaController;
use App\Http\Controllers\AdminController;


// ========================================
// BERANDA RUANG KARYA
// ========================================

Route::get('/', function () {

    // BERANDA PENGUNJUNG (BELUM LOGIN)
    if (!Auth::check()) {

        $cari = request('cari');

        $baseQuery = function () use ($cari) {
            return Karya::with(['pengguna', 'kategori'])
                ->withCount([
                    'likes',
                    'komentars as komentar_count',
                    'favorits'
                ])
                ->whereIn('status', ['diterbitkan', 'terbitkan'])
                ->when($cari, function ($query, $cari) {
                    $query->where(function ($q) use ($cari) {
                        $q->where('judul', 'like', "%{$cari}%")
                            ->orWhere('nama_pencipta', 'like', "%{$cari}%")
                            ->orWhere('deskripsi', 'like', "%{$cari}%")
                            ->orWhere('isi', 'like', "%{$cari}%");
                    });
                });
        };

        // 4 KARYA TERPOPULER
        $terpopuler = $baseQuery()
            ->orderByDesc('likes_count')
            ->orderByDesc('tanggal_upload')
            ->take(4)
            ->get();

        // 4 KARYA PUISI
        $puisis = $baseQuery()
            ->whereHas('kategori', function ($query) {
                $query->where('nama_kategori', 'like', '%Puisi%');
            })
            ->orderByDesc('tanggal_upload')
            ->take(4)
            ->get();

        // 4 KARYA CERPEN
        $cerpens = $baseQuery()
            ->whereHas('kategori', function ($query) {
                $query->where('nama_kategori', 'like', '%Cerpen%');
            })
            ->orderByDesc('tanggal_upload')
            ->take(4)
            ->get();

        return view('galeri.index', compact(
            'terpopuler',
            'puisis',
            'cerpens'
        ));
    }


    // ========================================
    // BERANDA PENGGUNA (SUDAH LOGIN)
    // ========================================

    $userId = Auth::user()->id_pengguna;

    // AMBIL KARYA PENGGUNA YANG SUDAH DITERBITKAN
    $karyaData = Karya::with(['pengguna', 'kategori'])
        ->addSelect('karya.*')
        ->addSelect([
            'nama_genre' => DB::table('genre')
                ->select('nama_genre')
                ->whereColumn('genre.id_genre', 'karya.id_genre')
                ->limit(1)
        ])
        ->whereIn('status', ['diterbitkan', 'terbitkan'])
        ->withCount([
            'likes',
            'komentars as komentar_count',
            'favorits'
        ])
        ->withExists([
            'likes as sudah_dilike' => function ($query) use ($userId) {
                $query->where('id_pengguna', $userId);
            },
            'favorits as sudah_disimpan' => function ($query) use ($userId) {
                $query->where('id_pengguna', $userId);
            }
        ])
        ->get();

    // AMBIL POSTINGAN ADMIN
    $postinganData = \App\Models\PostinganAdmin::with('admin')
        ->get();

    // GABUNGKAN KARYA DAN POSTINGAN ADMIN
    $semuaFeed = collect();

    // MASUKKAN KARYA PENGGUNA
    foreach ($karyaData as $karya) {
        $semuaFeed->push((object) [
            'jenis' => 'karya',
            'data' => $karya,
            'urutan' => $karya->tanggal_upload
                ? strtotime($karya->tanggal_upload)
                : 0,
        ]);
    }

    // MASUKKAN POSTINGAN ADMIN
    foreach ($postinganData as $info) {
        $semuaFeed->push((object) [
            'jenis' => 'admin',
            'data' => $info,
            'urutan' => $info->tanggal_posting
                ? strtotime($info->tanggal_posting)
                : 0,
        ]);
    }

    // URUTKAN BERDASARKAN WAKTU TERBARU
    $semuaFeed = $semuaFeed
        ->sortByDesc('urutan')
        ->values();

    // PAGINATION 12 DATA PER HALAMAN
    $halamanSekarang = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();

    $perHalaman = 12;

    $itemHalaman = $semuaFeed
        ->forPage($halamanSekarang, $perHalaman)
        ->values();

    $feed = new \Illuminate\Pagination\LengthAwarePaginator(
        $itemHalaman,
        $semuaFeed->count(),
        $perHalaman,
        $halamanSekarang,
        [
            'path' => request()->url(),
            'query' => request()->query()
        ]
    );

    // PENGGUNA YANG MEMILIKI KARYA TERBIT
    $storyUsers = Karya::query()
        ->whereIn('status', ['diterbitkan', 'terbitkan'])
        ->select('id_pengguna')
        ->selectRaw('MAX(tanggal_upload) as tanggal_terbaru')
        ->groupBy('id_pengguna')
        ->orderByDesc('tanggal_terbaru')
        ->take(10)
        ->get()
        ->map(function ($item) {
            return Pengguna::find($item->id_pengguna);
        })
        ->filter();

    // REKOMENDASI KREATOR
    $recommendedUsers = Pengguna::where(
        'id_pengguna',
        '!=',
        $userId
    )->take(5)->get();

    // PENGGUNA YANG DIIKUTI
    $penggunaDiikuti = DB::table('pengikut')
        ->join(
            'pengguna',
            'pengikut.id_diikuti',
            '=',
            'pengguna.id_pengguna'
        )
        ->where('pengikut.id_pengikut', $userId)
        ->select(
            'pengguna.id_pengguna',
            'pengguna.nama',
            'pengguna.username',
            'pengguna.foto_profile'
        )
        ->get();

    return view('pengguna.beranda_pengguna', compact(
        'feed',
        'storyUsers',
        'recommendedUsers',
        'penggunaDiikuti'
    ));

})->name('home');


// ========================================
// LOGIN DAN REGISTRASI
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('galeri.index');
    })->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->name('login.process');

    Route::get('/register', function () {
        return view('galeri.index');
    })->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.process');

});


// ========================================
// FITUR KARYA DAN LOGOUT
// ========================================

Route::middleware('auth')->group(function () {

    Route::get('/karya/cerita/create', [
        KaryaController::class,
        'createCerita'
    ])->name('karya.cerita');

    Route::post('/karya', [
        KaryaController::class,
        'store'
    ])->name('karya.store');

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

});


// ========================================
// DASHBOARD PENGGUNA
// ========================================

Route::get('/dashboard', [
    PenggunaController::class,
    'dashboard'
])->middleware('auth')->name('dashboard');


// ========================================
// AKTIVITAS PENGGUNA
// ========================================

Route::get('/aktivitas', [
    AktivitasController::class,
    'index'
])->middleware('auth')->name('aktivitas');


// ========================================
// PENGATURAN PENGGUNA
// ========================================

Route::middleware('auth')->group(function () {

    Route::get('/pengaturan-pengguna', [
        ProfilController::class,
        'edit'
    ])->name('profil.edit');

    Route::put('/pengaturan-pengguna', [
        ProfilController::class,
        'update'
    ])->name('profil.update');

});


// ========================================
// PROFIL KREATOR
// ========================================

Route::middleware('auth')->group(function () {

    Route::get('/profil', [
        ProfilController::class,
        'showMine'
    ])->name('profil.show');

    Route::get('/profil/{id_pengguna}', [
        ProfilController::class,
        'show'
    ])->whereNumber('id_pengguna')
      ->name('profil.user');

    Route::post('/profil/{id_pengguna}/ikuti', [
        ProfilController::class,
        'follow'
    ])->whereNumber('id_pengguna')
      ->name('profil.follow');

    Route::delete('/profil/{id_pengguna}/ikuti', [
        ProfilController::class,
        'unfollow'
    ])->whereNumber('id_pengguna')
      ->name('profil.unfollow');

});


// ========================================
// DETAIL DAN INTERAKSI KARYA
// ========================================

Route::get('/karya/{karya}', [
    KaryaController::class,
    'show'
])->name('karya.show');

Route::middleware('auth')->group(function () {

    Route::delete('/karya/{karya}', [
        KaryaController::class,
        'destroy'
    ])->name('karya.destroy');

    Route::post('/karya/{karya}/like', [
        KaryaController::class,
        'toggleLike'
    ])->name('karya.like');

    Route::post('/karya/{karya}/simpan', [
        KaryaController::class,
        'toggleFavorit'
    ])->name('karya.favorit');

    Route::post('/karya/{karya}/komentar', [
        KaryaController::class,
        'storeKomentar'
    ])->name('karya.komentar');

});


// ========================================
// JELAJAHI KARYA DAN KREATOR
// ========================================

Route::get('/jelajahi', [
    JelajahiController::class,
    'index'
])->middleware('auth')->name('jelajahi');


// ========================================
// LIBRARY
// ========================================

Route::middleware('auth')->group(function () {

    Route::get('/library', [
        LibraryController::class,
        'index'
    ])->name('library');

    Route::post('/library/simpan/{id}', [
        LibraryController::class,
        'simpan'
    ])->name('library.simpan');

    Route::delete('/library/hapus/{id}', [
        LibraryController::class,
        'hapus'
    ])->name('library.hapus');

});


// ========================================
// KARYA SAYA
// ========================================

Route::middleware('auth')->group(function () {

    // DAFTAR KARYA SAYA
    Route::get('/karya-saya', [
        KaryaSayaController::class,
        'index'
    ])->name('karya.saya');

    // FORM EDIT KARYA
    Route::get('/karya-saya/{id}/edit', [
        KaryaSayaController::class,
        'edit'
    ])->name('karya.edit');

    // SIMPAN PERUBAHAN KARYA
    Route::put('/karya-saya/{id}', [
        KaryaSayaController::class,
        'update'
    ])->name('karya.update');

    // HAPUS KARYA
    Route::delete('/karya-saya/{id}', [
        KaryaSayaController::class,
        'destroy'
    ])->name('karya.saya.destroy');

});


// ========================================
// DRAFT SAYA
// ========================================

Route::get('/draft-saya', [
    KaryaController::class,
    'drafts'
])->middleware('auth')->name('karya.draft');

Route::get('/draft-saya/{karya}/edit', [
    KaryaController::class,
    'editDraft'
])->middleware('auth')->name('karya.draft.edit');

Route::put('/draft-saya/{karya}', [
    KaryaController::class,
    'updateDraft'
])->middleware('auth')->name('karya.draft.update');

Route::delete('/draft/{id_karya}', [
    KaryaController::class,
    'hapusDraft'
])->middleware('auth')->name('karya.draft.hapus');


// ========================================
// DASHBOARD DAN LOGOUT ADMIN
// ========================================

Route::get('/admin/beranda', [
    AdminController::class,
    'beranda'
])->name('admin.beranda');

Route::get('/admin/dashboard', [
    AdminController::class,
    'dashboard'
])->name('admin.dashboard');

Route::get('/admin/laporan', [
    AdminController::class,
    'laporan'
])->name('admin.laporan');

Route::get('/admin/pengguna', [
    AdminController::class,
    'pengguna'
])->name('admin.pengguna');

Route::get('/admin/cerita', [
    AdminController::class,
    'cerita'
])->name('admin.cerita');


// ========================================
// KATEGORI DAN GENRE ADMIN
// ========================================

Route::get('/admin/kategori', [
    AdminController::class,
    'kategori'
])->name('admin.kategori');

Route::post('/admin/kategori', [
    AdminController::class,
    'simpanKategori'
])->name('admin.kategori.simpan');

Route::post('/admin/kategori/{id}/genre', [
    AdminController::class,
    'simpanGenre'
])->name('admin.genre.simpan');

Route::put('/admin/kategori/{id}', [
    AdminController::class,
    'updateKategori'
])->name('admin.kategori.update');

Route::delete('/admin/kategori/{id}', [
    AdminController::class,
    'hapusKategori'
])->name('admin.kategori.hapus');

Route::put('/admin/genre/{id}', [
    AdminController::class,
    'updateGenre'
])->name('admin.genre.update');

Route::delete('/admin/genre/{id}', [
    AdminController::class,
    'hapusGenre'
])->name('admin.genre.hapus');


// ========================================
// ANALITIK ADMIN
// ========================================

Route::get('/admin/analitik', [
    AdminController::class,
    'analitik'
])->name('admin.analitik');


// ========================================
// PROFIL ADMIN
// ========================================

Route::get('/admin/profil-admin', [
    AdminController::class,
    'profilAdmin'
])->name('admin.profil-admin');

Route::post('/admin/profil-admin/posting', [
    AdminController::class,
    'buatPostingan'
])->name('admin.profil-admin.posting');

Route::delete('/admin/profil-admin/posting/{id}', [
    AdminController::class,
    'hapusPostingan'
])->name('admin.profil-admin.posting.hapus');


// ========================================
// PENGATURAN PROFIL ADMIN
// ========================================

Route::get('/admin/pengaturan-profil', [
    AdminController::class,
    'pengaturanProfil'
])->name('admin.pengaturan-profil');

Route::put('/admin/pengaturan-profil/update', [
    AdminController::class,
    'updateProfilAdmin'
])->name('admin.pengaturan-profil.update');

Route::get('/admin/cerita/{id}', [
    AdminController::class,
    'detailCerita'
])->name('admin.detail-cerita');

Route::post('/admin/logout', [
    AdminController::class,
    'logout'
])->name('admin.logout');
