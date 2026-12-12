<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JelajahiController extends Controller
{
    public function index(Request $request)
    {
        $penggunaLogin = auth()->user();

        $q = $request->input('q');
        $kategori = $request->input('kategori');

        // ==========================================
        // PENCARIAN KARYA
        // ==========================================
        $karyaQuery = DB::table('karya')
            ->leftJoin(
                'pengguna',
                'karya.id_pengguna',
                '=',
                'pengguna.id_pengguna'
            )
            ->leftJoin(
                'kategori',
                'karya.id_kategori',
                '=',
                'kategori.id_kategori'
            )
            ->leftJoin(
                'genre',
                'karya.id_genre',
                '=',
                'genre.id_genre'
            )
            ->select(
                'karya.*',
                'pengguna.nama',
                'pengguna.username',
                'pengguna.foto_profile',
                'kategori.nama_kategori',
                'genre.nama_genre'
            )

            // JUMLAH LIKE
            ->selectSub(function ($query) {
                $query->from('likes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'likes.id_karya',
                        'karya.id_karya'
                    );
            }, 'likes_count')

            // JUMLAH KOMENTAR
            ->selectSub(function ($query) {
                $query->from('komentar')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'komentar.id_karya',
                        'karya.id_karya'
                    );
            }, 'komentar_count')

            // JUMLAH SIMPAN
            ->selectSub(function ($query) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'favorit.id_karya',
                        'karya.id_karya'
                    );
            }, 'favorits_count')

            // STATUS LIKE PENGGUNA LOGIN
            ->selectSub(function ($query) use ($penggunaLogin) {
                $query->from('likes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'likes.id_karya',
                        'karya.id_karya'
                    )
                    ->when($penggunaLogin, function ($subQuery) use ($penggunaLogin) {
                        $subQuery->where(
                            'likes.id_pengguna',
                            $penggunaLogin->id_pengguna
                        );
                    }, function ($subQuery) {
                        $subQuery->whereRaw('1 = 0');
                    });
            }, 'sudah_dilike')

            // STATUS SIMPAN PENGGUNA LOGIN
            ->selectSub(function ($query) use ($penggunaLogin) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'favorit.id_karya',
                        'karya.id_karya'
                    )
                    ->when($penggunaLogin, function ($subQuery) use ($penggunaLogin) {
                        $subQuery->where(
                            'favorit.id_pengguna',
                            $penggunaLogin->id_pengguna
                        );
                    }, function ($subQuery) {
                        $subQuery->whereRaw('1 = 0');
                    });
            }, 'sudah_disimpan');

        // ==========================================
        // FILTER PENCARIAN
        // ==========================================
        if ($q) {
            $karyaQuery->where(function ($query) use ($q) {
                $query->where('karya.judul', 'like', "%{$q}%")
                    ->orWhere('karya.deskripsi', 'like', "%{$q}%")
                    ->orWhere('karya.nama_pencipta', 'like', "%{$q}%")
                    ->orWhere('genre.nama_genre', 'like', "%{$q}%");
            });
        }

        // ==========================================
        // FILTER KATEGORI
        // ==========================================
        if ($kategori && $kategori !== 'Explore') {
            $karyaQuery->where(
                'kategori.nama_kategori',
                $kategori
            );
        }

        // ==========================================
        // AMBIL DATA KARYA
        // ==========================================
        $karyas = $karyaQuery
            ->orderByDesc('karya.tanggal_upload')
            ->paginate(8, ['*'], 'karya_page')
            ->withQueryString();

        // ==========================================
        // HASIL PENCARIAN KREATOR
        // ==========================================
        $hasilKreator = collect();

        if ($q) {
            $hasilKreator = DB::table('pengguna')
                ->where(function ($query) use ($q) {
                    $query->where('nama', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                })
                ->paginate(6, ['*'], 'kreator_page')
                ->withQueryString();
        }

        // ==========================================
        // REKOMENDASI KREATOR
        // ==========================================
        $recommendedUsers = DB::table('pengguna')
            ->when($penggunaLogin, function ($query) use ($penggunaLogin) {
                $query->where(
                    'id_pengguna',
                    '!=',
                    $penggunaLogin->id_pengguna
                );
            })
            ->inRandomOrder()
            ->limit(5)
            ->get();

        // ==========================================
        // DAFTAR KATEGORI
        // ==========================================
        $kategoris = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();

        // ==========================================
        // KIRIM DATA KE HALAMAN JELAJAHI
        // ==========================================
        return view('pengguna.jelajahi', compact(
            'q',
            'kategori',
            'karyas',
            'hasilKreator',
            'recommendedUsers',
            'kategoris'
        ));
    }
}
