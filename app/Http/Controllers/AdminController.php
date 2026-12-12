<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin;
use App\Models\Karya;
use App\Models\PostinganAdmin;

class AdminController extends Controller
{
    // MENGAMBIL DATA ADMIN YANG SEDANG LOGIN
    private function ambilAdmin()
    {
        return DB::table('admin')
            ->where('id_admin', session('admin_id'))
            ->first();
    }

    // DASHBOARD
    public function dashboard()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        // RINGKASAN PLATFORM
        $totalPengguna = DB::table('pengguna')->count();
        $totalKarya = DB::table('karya')->count();

        $totalGenreCerpen = DB::table('genre')
            ->join('kategori', 'genre.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['cerpen'])
            ->count();

        $totalGenrePuisi = DB::table('genre')
            ->join('kategori', 'genre.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['puisi'])
            ->count();

        // CERITA TERBARU
        $karyaTerbaru = DB::table('karya')
            ->leftJoin('pengguna', 'karya.id_pengguna', '=', 'pengguna.id_pengguna')
            ->select(
                'karya.*',
                'pengguna.nama'
            )
            ->orderByDesc('karya.tanggal_upload')
            ->limit(5)
            ->get();

        // PERINGKAT KARYA TERBANYAK
        $penggunaKaryaTerbanyak = DB::table('pengguna as p')
            ->leftJoin('karya as k', 'p.id_pengguna', '=', 'k.id_pengguna')
            ->select(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.foto_profile'
            )
            ->selectRaw('COUNT(k.id_karya) AS total_karya')
            ->groupBy(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.foto_profile'
            )
            ->orderByDesc('total_karya')
            ->orderBy('p.nama')
            ->limit(5)
            ->get();

        // PERINGKAT LIKE TERBANYAK
        $penggunaLikeTerbanyak = DB::table('pengguna as p')
            ->leftJoin('karya as k', 'p.id_pengguna', '=', 'k.id_pengguna')
            ->leftJoin('likes as l', 'k.id_karya', '=', 'l.id_karya')
            ->select(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.foto_profile'
            )
            ->selectRaw('COUNT(l.id_like) AS total_like')
            ->groupBy(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.foto_profile'
            )
            ->orderByDesc('total_like')
            ->orderBy('p.nama')
            ->limit(5)
            ->get();

        // PERINGKAT PENGIKUT TERBANYAK
        $penggunaPengikutTerbanyak = DB::table('pengguna as p')
            ->leftJoin('pengikut as pg', 'p.id_pengguna', '=', 'pg.id_diikuti')
            ->select(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.foto_profile'
            )
            ->selectRaw('COUNT(pg.id_pengikut) AS total_pengikut')
            ->groupBy(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.foto_profile'
            )
            ->orderByDesc('total_pengikut')
            ->orderBy('p.nama')
            ->limit(5)
            ->get();

        // 5 CERITA TERPOPULER BERDASARKAN JUMLAH LIKE
        $ceritaTerpopuler = DB::table('karya as k')
            ->leftJoin('pengguna as p', 'k.id_pengguna', '=', 'p.id_pengguna')
            ->leftJoin('likes as l', 'k.id_karya', '=', 'l.id_karya')
            ->select(
                'k.id_karya',
                'k.judul',
                'k.nama_pencipta',
                'k.tanggal_upload',
                'k.status',
                'p.nama as nama_pengguna'
            )
            ->selectRaw('COUNT(l.id_like) AS total_like')
            ->groupBy(
                'k.id_karya',
                'k.judul',
                'k.nama_pencipta',
                'k.tanggal_upload',
                'k.status',
                'p.nama'
            )
            ->orderByDesc('total_like')
            ->orderByDesc('k.tanggal_upload')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'admin',
            'totalPengguna',
            'totalKarya',
            'totalGenreCerpen',
            'totalGenrePuisi',
            'karyaTerbaru',
            'ceritaTerpopuler',
            'penggunaKaryaTerbanyak',
            'penggunaLikeTerbanyak',
            'penggunaPengikutTerbanyak'
        ));
    }

    // BERANDA ADMIN
    public function beranda()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        $totalPengguna = DB::table('pengguna')->count();
        $totalKarya = DB::table('karya')->count();
        $totalKategori = DB::table('kategori')->count();

        $totalGenreCerpen = DB::table('genre')
            ->join('kategori', 'genre.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['cerpen'])
            ->count();

        $totalGenrePuisi = DB::table('genre')
            ->join('kategori', 'genre.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['puisi'])
            ->count();

        $fotoAdminTersedia = $admin
            && !empty($admin->foto_profile)
            && Storage::disk('public')->exists($admin->foto_profile);

        $karyaTerbaru = Karya::with(['pengguna', 'kategori'])
            ->where('status', 'diterbitkan')
            ->orderByDesc('tanggal_upload')
            ->limit(6)
            ->get();

        return view('admin.beranda', compact(
            'admin',
            'fotoAdminTersedia',
            'totalPengguna',
            'totalKarya',
            'totalKategori',
            'totalGenreCerpen',
            'totalGenrePuisi',
            'karyaTerbaru'
        ));
    }

    // DATA PENGGUNA
    public function pengguna()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        $jumlahFollowers = DB::table('pengikut')
            ->select('id_diikuti')
            ->selectRaw('COUNT(*) as total_followers')
            ->groupBy('id_diikuti');

        $jumlahFollowing = DB::table('pengikut')
            ->select('id_pengikut')
            ->selectRaw('COUNT(*) as total_following')
            ->groupBy('id_pengikut');

        $jumlahKarya = DB::table('karya')
            ->select('id_pengguna')
            ->selectRaw('COUNT(*) as total_karya')
            ->groupBy('id_pengguna');

        $jumlahLikes = DB::table('likes as l')
            ->join('karya as k', 'l.id_karya', '=', 'k.id_karya')
            ->select('k.id_pengguna')
            ->selectRaw('COUNT(l.id_like) as total_like')
            ->groupBy('k.id_pengguna');

        $jumlahKomentar = DB::table('komentar as km')
            ->join('karya as k', 'km.id_karya', '=', 'k.id_karya')
            ->select('k.id_pengguna')
            ->selectRaw('COUNT(km.id_komentar) as total_komentar')
            ->groupBy('k.id_pengguna');

        $daftarPengguna = DB::table('pengguna as p')
            ->leftJoinSub($jumlahFollowers, 'follower', function ($join) {
                $join->on('p.id_pengguna', '=', 'follower.id_diikuti');
            })
            ->leftJoinSub($jumlahFollowing, 'following', function ($join) {
                $join->on('p.id_pengguna', '=', 'following.id_pengikut');
            })
            ->leftJoinSub($jumlahKarya, 'karya', function ($join) {
                $join->on('p.id_pengguna', '=', 'karya.id_pengguna');
            })
            ->leftJoinSub($jumlahLikes, 'likes', function ($join) {
                $join->on('p.id_pengguna', '=', 'likes.id_pengguna');
            })
            ->leftJoinSub($jumlahKomentar, 'komentar', function ($join) {
                $join->on('p.id_pengguna', '=', 'komentar.id_pengguna');
            })
            ->select(
                'p.id_pengguna',
                'p.nama',
                'p.username',
                'p.email',
                'p.foto_profile',
                'p.tanggal_daftar'
            )
            ->selectRaw('COALESCE(follower.total_followers, 0) as total_followers')
            ->selectRaw('COALESCE(following.total_following, 0) as total_following')
            ->selectRaw('COALESCE(karya.total_karya, 0) as total_karya')
            ->selectRaw('COALESCE(likes.total_like, 0) as total_like')
            ->selectRaw('COALESCE(komentar.total_komentar, 0) as total_komentar')
            ->orderBy('p.nama')
            ->get();

        $totalPengguna = DB::table('pengguna')->count();

        return view('admin.pengguna', compact(
            'admin',
            'daftarPengguna',
            'totalPengguna'
        ));
    }

    // DATA CERITA
    public function cerita()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        $totalCerpen = DB::table('karya')
            ->join('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['cerpen'])
            ->count();

        $totalPuisi = DB::table('karya')
            ->join('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['puisi'])
            ->count();

        $totalCerita = $totalCerpen + $totalPuisi;

        $daftarCerita = DB::table('karya as k')
            ->leftJoin('pengguna as p', 'k.id_pengguna', '=', 'p.id_pengguna')
            ->leftJoin('kategori as kat', 'k.id_kategori', '=', 'kat.id_kategori')
            ->leftJoin('genre as g', function ($join) {
                $join->on('k.id_genre', '=', 'g.id_genre')
                    ->orOn('k.genre', '=', 'g.nama_genre');
            })
            ->leftJoinSub(
                DB::table('likes')
                    ->select('id_karya')
                    ->selectRaw('COUNT(*) as jumlah_like')
                    ->groupBy('id_karya'),
                'l',
                'k.id_karya',
                '=',
                'l.id_karya'
            )
            ->leftJoinSub(
                DB::table('favorit')
                    ->select('id_karya')
                    ->selectRaw('COUNT(*) as jumlah_simpan')
                    ->groupBy('id_karya'),
                'f',
                'k.id_karya',
                '=',
                'f.id_karya'
            )
            ->select(
                'k.*',
                'p.nama as nama_pengguna',
                'kat.nama_kategori',
                'g.nama_genre',
                DB::raw('COALESCE(l.jumlah_like, 0) as jumlah_like'),
                DB::raw('COALESCE(f.jumlah_simpan, 0) as jumlah_simpan')
            )
            ->orderByDesc('k.tanggal_upload')
            ->get();

        return view('admin.cerita', compact(
            'admin',
            'totalCerita',
            'totalCerpen',
            'totalPuisi',
            'daftarCerita'
        ));
    }

    // DETAIL CERITA UNTUK ADMIN
public function detailCerita($id)
{
    if (!session()->has('admin_id')) {
        return redirect()->route('login');
    }

    $admin = $this->ambilAdmin();

    $cerita = DB::table('karya as k')
        ->leftJoin('pengguna as p', 'k.id_pengguna', '=', 'p.id_pengguna')
        ->leftJoin('kategori as kat', 'k.id_kategori', '=', 'kat.id_kategori')
        ->leftJoin('genre as g', function ($join) {
            $join->on('k.id_genre', '=', 'g.id_genre')
                ->orOn('k.genre', '=', 'g.nama_genre');
        })
        ->select(
            'k.*',
            'p.nama as nama_pengguna',
            'p.username',
            'kat.nama_kategori',
            'g.nama_genre'
        )
        ->where('k.id_karya', $id)
        ->first();

    if (!$cerita) {
        abort(404, 'Cerita tidak ditemukan.');
    }

    return view('admin.detail-cerita', compact(
        'admin',
        'cerita'
    ));
}
    // HALAMAN KATEGORI DAN GENRE
    public function kategori()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        $kategoriKarya = DB::table('kategori')
            ->orderBy('id_kategori')
            ->get();

        $genrePerKategori = DB::table('genre')
            ->orderBy('nama_genre')
            ->get()
            ->groupBy('id_kategori');

        $idCerpen = DB::table('kategori')
            ->whereRaw('LOWER(nama_kategori) = ?', ['cerpen'])
            ->value('id_kategori');

        $idPuisi = DB::table('kategori')
            ->whereRaw('LOWER(nama_kategori) = ?', ['puisi'])
            ->value('id_kategori');

        $totalGenreCerpen = $idCerpen
            ? DB::table('genre')->where('id_kategori', $idCerpen)->count()
            : 0;

        $totalGenrePuisi = $idPuisi
            ? DB::table('genre')->where('id_kategori', $idPuisi)->count()
            : 0;

        $totalKategoriKarya = $kategoriKarya->count();

        return view('admin.kategori', compact(
            'admin',
            'kategoriKarya',
            'genrePerKategori',
            'totalKategoriKarya',
            'totalGenreCerpen',
            'totalGenrePuisi',
            'idCerpen',
            'idPuisi'
        ));
    }

    // MENAMBAHKAN JENIS KARYA
    public function simpanKategori(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $nama = trim($request->nama_kategori);

        $sudahAda = DB::table('kategori')
            ->whereRaw('LOWER(nama_kategori) = ?', [strtolower($nama)])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'nama_kategori' => 'Jenis karya tersebut sudah tersedia.'
            ]);
        }

        $idKategori = (DB::table('kategori')->max('id_kategori') ?? 0) + 1;

        DB::table('kategori')->insert([
            'id_kategori' => $idKategori,
            'nama_kategori' => $nama,
            'jenis_kategori' => 'cerita',
            'deskripsi' => trim($request->deskripsi),
        ]);

        return redirect()->route('admin.kategori')
            ->with('success', 'Jenis karya berhasil ditambahkan.');
    }

    // MENGUBAH JENIS KARYA
    public function updateKategori(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $kategori = DB::table('kategori')
            ->where('id_kategori', $id)
            ->first();

        if (!$kategori) {
            return back()->with('error', 'Jenis karya tidak ditemukan.');
        }

        if (in_array(strtolower(trim($kategori->nama_kategori)), ['cerpen', 'puisi'])) {
            return back()->with('error', 'Jenis karya bawaan tidak dapat diubah.');
        }

        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $nama = trim($request->nama_kategori);

        $sudahAda = DB::table('kategori')
            ->whereRaw('LOWER(nama_kategori) = ?', [strtolower($nama)])
            ->where('id_kategori', '!=', $id)
            ->exists();

        if ($sudahAda) {
            return back()->withErrors([
                'nama_kategori' => 'Nama jenis karya sudah digunakan.'
            ]);
        }

        DB::table('kategori')
            ->where('id_kategori', $id)
            ->update([
                'nama_kategori' => $nama,
                'deskripsi' => trim($request->deskripsi),
            ]);

        return back()->with('success', 'Jenis karya berhasil diperbarui.');
    }

    // MENGHAPUS JENIS KARYA
    public function hapusKategori($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $kategori = DB::table('kategori')
            ->where('id_kategori', $id)
            ->first();

        if (!$kategori) {
            return back()->with('error', 'Jenis karya tidak ditemukan.');
        }

        if (in_array(strtolower(trim($kategori->nama_kategori)), ['cerpen', 'puisi'])) {
            return back()->with('error', 'Cerpen dan Puisi merupakan jenis karya bawaan dan tidak dapat dihapus.');
        }

        $dipakai = DB::table('karya')
            ->where('id_kategori', $id)
            ->exists();

        if ($dipakai) {
            return back()->with('error', 'Jenis karya tidak bisa dihapus karena sudah digunakan oleh pengguna.');
        }

        DB::table('kategori')
            ->where('id_kategori', $id)
            ->delete();

        return back()->with('success', 'Jenis karya berhasil dihapus.');
    }

    // MENAMBAHKAN GENRE
    public function simpanGenre(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_genre' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori = DB::table('kategori')
            ->where('id_kategori', $id)
            ->first();

        if (!$kategori) {
            return back()->with('error', 'Jenis karya tidak ditemukan.');
        }

        $nama = trim($request->nama_genre);

        $sudahAda = DB::table('genre')
            ->where('id_kategori', $id)
            ->whereRaw('LOWER(nama_genre) = ?', [strtolower($nama)])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'nama_genre' => 'Genre tersebut sudah tersedia.'
            ]);
        }

        DB::table('genre')->insert([
            'id_kategori' => $id,
            'nama_genre' => $nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori')
            ->with('success', 'Genre berhasil ditambahkan ke ' . $kategori->nama_kategori . '.');
    }

    // MENGUBAH GENRE
    public function updateGenre(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $genre = DB::table('genre')
            ->where('id_genre', $id)
            ->first();

        if (!$genre) {
            return back()->with('error', 'Genre tidak ditemukan.');
        }

        $request->validate([
            'nama_genre' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $nama = trim($request->nama_genre);

        $sudahAda = DB::table('genre')
            ->where('id_kategori', $genre->id_kategori)
            ->where('id_genre', '!=', $id)
            ->whereRaw('LOWER(nama_genre) = ?', [strtolower($nama)])
            ->exists();

        if ($sudahAda) {
            return back()->withErrors([
                'nama_genre' => 'Genre tersebut sudah tersedia.'
            ]);
        }

        DB::table('genre')
            ->where('id_genre', $id)
            ->update([
                'nama_genre' => $nama,
                'deskripsi' => $request->deskripsi,
            ]);

        return back()->with('success', 'Genre berhasil diperbarui.');
    }

    // MENGHAPUS GENRE
    public function hapusGenre($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $genre = DB::table('genre')
            ->where('id_genre', $id)
            ->first();

        if (!$genre) {
            return back()->with('error', 'Genre tidak ditemukan.');
        }

        $dipakai = DB::table('karya')
            ->where('id_genre', $id)
            ->exists();

        if ($dipakai) {
            return back()->with('error', 'Genre tidak bisa dihapus karena sudah digunakan oleh karya.');
        }

        DB::table('genre')
            ->where('id_genre', $id)
            ->delete();

        return back()->with('success', 'Genre berhasil dihapus.');
    }

    // HALAMAN ANALITIK
    public function analitik()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        // RINGKASAN UTAMA
        $totalPengguna = DB::table('pengguna')->count();
        $totalCerita = DB::table('karya')->count();
        $totalLike = DB::table('likes')->count();
        $totalSimpan = DB::table('favorit')->count();

        // TOTAL CERPEN DAN PUISI
        $totalCerpen = DB::table('karya')
            ->join('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['cerpen'])
            ->count();

        $totalPuisi = DB::table('karya')
            ->join('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->whereRaw('LOWER(kategori.nama_kategori) = ?', ['puisi'])
            ->count();

        // DATA UNGGAHAN CERITA SELAMA 6 BULAN TERAKHIR
        $labelBulan = [];
        $dataUnggahan = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->startOfMonth()->subMonths($i);

            $labelBulan[] = $bulan->format('M Y');

            $dataUnggahan[] = DB::table('karya')
                ->whereYear('tanggal_upload', $bulan->year)
                ->whereMonth('tanggal_upload', $bulan->month)
                ->count();
        }

        // DATA KATEGORI CERPEN DAN PUISI
        $labelKategori = ['Cerpen', 'Puisi'];
        $dataKategori = [$totalCerpen, $totalPuisi];

        // GENRE PALING BANYAK DIGUNAKAN
        $genreTerpopuler = DB::table('genre as g')
            ->leftJoin('karya as k', 'g.id_genre', '=', 'k.id_genre')
            ->select('g.nama_genre')
            ->selectRaw('COUNT(k.id_karya) as total_karya')
            ->groupBy('g.id_genre', 'g.nama_genre')
            ->orderByDesc('total_karya')
            ->limit(5)
            ->get();

        // CERITA PALING POPULER BERDASARKAN JUMLAH LIKE
        $ceritaTerpopuler = DB::table('karya as k')
            ->leftJoin('pengguna as p', 'k.id_pengguna', '=', 'p.id_pengguna')
            ->leftJoin('likes as l', 'k.id_karya', '=', 'l.id_karya')
            ->select(
                'k.id_karya',
                'k.judul',
                'k.nama_pencipta',
                'p.nama'
            )
            ->selectRaw('COUNT(l.id_like) as total_like')
            ->groupBy(
                'k.id_karya',
                'k.judul',
                'k.nama_pencipta',
                'p.nama'
            )
            ->orderByDesc('total_like')
            ->limit(5)
            ->get();

        // DATA GENRE UNTUK GRAFIK
        $labelGenre = $genreTerpopuler->pluck('nama_genre')->values();
        $dataGenre = $genreTerpopuler->pluck('total_karya')->values();

        // TOTAL PENGGUNA BARU BULAN INI
        $penggunaBaruBulanIni = DB::table('pengguna')
            ->whereYear('tanggal_daftar', now()->year)
            ->whereMonth('tanggal_daftar', now()->month)
            ->count();

        // TOTAL PENGGUNA YANG PERNAH MENGUNGGAH KARYA
        $totalPenggunaAktif = DB::table('karya')
            ->distinct()
            ->count('id_pengguna');

        // TOTAL PENGGUNA YANG BELUM PERNAH MENGUNGGAH KARYA
        $totalPenggunaBelumAktif = max(0, $totalPengguna - $totalPenggunaAktif);

        // GRAFIK PERTUMBUHAN PENGGUNA SELAMA 6 BULAN TERAKHIR
        $labelBulanPengguna = [];
        $dataPenggunaBaru = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->startOfMonth()->subMonths($i);

            $labelBulanPengguna[] = $bulan->format('M Y');

            $dataPenggunaBaru[] = DB::table('pengguna')
                ->whereYear('tanggal_daftar', $bulan->year)
                ->whereMonth('tanggal_daftar', $bulan->month)
                ->count();
        }

        return view('admin.analitik', compact(
            'admin',
            'totalPengguna',
            'totalCerita',
            'totalLike',
            'totalSimpan',
            'totalCerpen',
            'totalPuisi',
            'labelBulan',
            'dataUnggahan',
            'labelKategori',
            'dataKategori',
            'genreTerpopuler',
            'ceritaTerpopuler',
            'labelGenre',
            'dataGenre',
            'penggunaBaruBulanIni',
            'totalPenggunaAktif',
            'totalPenggunaBelumAktif',
            'labelBulanPengguna',
            'dataPenggunaBaru'
        ));
    }

    // HALAMAN LAPORAN
    public function laporan(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $admin = $this->ambilAdmin();

        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $bulanTerpilih = $bulan;
        $tahunTerpilih = $tahun;

        $daftarBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $daftarTahun = range(
            now()->year,
            max(2020, now()->year - 10)
        );

        $queryKarya = DB::table('karya');

        if ($bulan !== null && $bulan !== '') {
            $queryKarya->whereMonth('tanggal_upload', $bulan);
        }

        if ($tahun !== null && $tahun !== '') {
            $queryKarya->whereYear('tanggal_upload', $tahun);
        }

        $totalKarya = (clone $queryKarya)->count();

        $totalPengguna = DB::table('pengguna')->count();

        $totalDipublikasikan = (clone $queryKarya)
            ->whereIn('status', [
                'dipublikasikan',
                'publik',
                'diterbitkan',
                'published',
                'disetujui'
            ])
            ->count();

        $totalDraft = (clone $queryKarya)
            ->where('status', 'draft')
            ->count();

        $rekapKategori = (clone $queryKarya)
            ->leftJoin('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->select(
                'kategori.nama_kategori',
                DB::raw('COUNT(karya.id_karya) as total')
            )
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
            ->get();

        $riwayatKarya = (clone $queryKarya)
            ->leftJoin('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->select(
                'karya.*',
                'kategori.nama_kategori'
            )
            ->orderByDesc('karya.tanggal_upload')
            ->get();

        if ($bulan && $tahun) {
            $labelPeriode = $daftarBulan[(int) $bulan] . ' ' . $tahun;
        } elseif ($bulan) {
            $labelPeriode = $daftarBulan[(int) $bulan] . ' Semua Tahun';
        } elseif ($tahun) {
            $labelPeriode = 'Semua Bulan ' . $tahun;
        } else {
            $labelPeriode = 'Semua Data';
        }

        return view('admin.laporan', compact(
            'admin',
            'bulan',
            'tahun',
            'daftarBulan',
            'daftarTahun',
            'bulanTerpilih',
            'tahunTerpilih',
            'labelPeriode',
            'totalPengguna',
            'totalKarya',
            'totalDipublikasikan',
            'totalDraft',
            'rekapKategori',
            'riwayatKarya'
        ));
    }

    // HALAMAN PROFIL ADMIN
    public function profilAdmin()
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $admin = Admin::where('id_admin', session('admin_id'))
            ->firstOrFail();

        $postingan = PostinganAdmin::where('id_admin', $admin->id_admin)
            ->orderBy('tanggal_posting', 'desc')
            ->get();

        return view('admin.profil-admin', compact(
            'admin',
            'postingan'
        ));
    }

    // MEMBUAT POSTINGAN ADMIN
    public function buatPostingan(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $request->validate([
            'isi_postingan' => 'required|string|max:5000',
            'foto_postingan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto_postingan')) {
            $foto = $request->file('foto_postingan')
                ->store('postingan-admin', 'public');
        }

        PostinganAdmin::create([
            'id_admin' => session('admin_id'),
            'isi_postingan' => $request->isi_postingan,
            'foto_postingan' => $foto,
            'tanggal_posting' => now(),
        ]);

        return redirect()->route('admin.profil-admin')
            ->with('success', 'Postingan berhasil diterbitkan.');
    }

    // MENGHAPUS POSTINGAN ADMIN
    public function hapusPostingan($id)
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $postingan = PostinganAdmin::where('id_postingan', $id)
            ->where('id_admin', session('admin_id'))
            ->firstOrFail();

        if (
            $postingan->foto_postingan &&
            Storage::disk('public')->exists($postingan->foto_postingan)
        ) {
            Storage::disk('public')->delete($postingan->foto_postingan);
        }

        $postingan->delete();

        return redirect()->route('admin.profil-admin')
            ->with('success', 'Postingan berhasil dihapus.');
    }

    // HALAMAN PENGATURAN PROFIL ADMIN
    public function pengaturanProfil()
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $admin = Admin::where('id_admin', session('admin_id'))
            ->firstOrFail();

        return view('admin.pengaturan-profil', compact('admin'));
    }

    // MEMPERBARUI PROFIL ADMIN
    public function updateProfilAdmin(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $admin = Admin::where('id_admin', session('admin_id'))
            ->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admin,email,' .
                $admin->id_admin . ',id_admin',
            'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password_lama' => 'required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->password_lama, $admin->password)) {
                return back()->with('error', 'Password lama tidak sesuai.');
            }

            $admin->password = Hash::make($request->password);
        }

        $admin->nama = $request->nama;
        $admin->email = $request->email;

        if ($request->hasFile('foto_profile')) {
            if (
                $admin->foto_profile &&
                Storage::disk('public')->exists($admin->foto_profile)
            ) {
                Storage::disk('public')->delete($admin->foto_profile);
            }

            $admin->foto_profile = $request->file('foto_profile')
                ->store('foto-admin', 'public');
        }

        $admin->save();

        session([
            'admin_nama' => $admin->nama
        ]);

        return redirect()->route('admin.pengaturan-profil')
            ->with('success', 'Pengaturan profil berhasil diperbarui.');
    }

    // LOGOUT ADMIN
    public function logout(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $request->session()->forget([
            'admin_id',
            'admin_nama'
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
