<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = auth()->user();
        $kategori = $request->query('kategori');

        $query = DB::table('favorit')
            ->join('karya', 'favorit.id_karya', '=', 'karya.id_karya')
            ->leftJoin('kategori', 'karya.id_kategori', '=', 'kategori.id_kategori')
            ->leftJoin('pengguna', 'karya.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('favorit.id_pengguna', $pengguna->id_pengguna)
            ->select(
                'favorit.id_favorit',
                'favorit.tanggal_simpan',
                'karya.*',
                'kategori.nama_kategori',
                'pengguna.nama',
                'pengguna.username'
            )

            // Nama genre karya
            ->selectSub(function ($query) {
                $query->from('genre')
                    ->select('nama_genre')
                    ->whereColumn('genre.id_genre', 'karya.id_genre')
                    ->limit(1);
            }, 'nama_genre')

            // Jumlah like
            ->selectSub(function ($query) {
                $query->from('likes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('likes.id_karya', 'karya.id_karya');
            }, 'likes_count')

            // Jumlah komentar
            ->selectSub(function ($query) {
                $query->from('komentar')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('komentar.id_karya', 'karya.id_karya');
            }, 'komentar_count')

            // Jumlah penyimpanan
            ->selectSub(function ($query) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('favorit.id_karya', 'karya.id_karya');
            }, 'favorits_count')

            // Status like pengguna yang sedang login
            ->selectSub(function ($query) use ($pengguna) {
                $query->from('likes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('likes.id_karya', 'karya.id_karya')
                    ->where('likes.id_pengguna', $pengguna->id_pengguna);
            }, 'sudah_dilike')

            // Status simpan pengguna yang sedang login
            ->selectSub(function ($query) use ($pengguna) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('favorit.id_karya', 'karya.id_karya')
                    ->where('favorit.id_pengguna', $pengguna->id_pengguna);
            }, 'sudah_disimpan');

        // Filter kategori
        if ($kategori) {
            $query->where('kategori.nama_kategori', $kategori);
        }

        // Pagination
        $karyas = $query
            ->orderByDesc('favorit.tanggal_simpan')
            ->paginate(8)
            ->withQueryString();

        return view('pengguna.library', compact('karyas', 'kategori'));
    }

    public function simpan($id)
    {
        $pengguna = auth()->user();

        $karya = DB::table('karya')
            ->where('id_karya', $id)
            ->first();

        if (!$karya) {
            return back()->with('error', 'Karya tidak ditemukan.');
        }

        $sudahAda = DB::table('favorit')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->where('id_karya', $id)
            ->exists();

        if (!$sudahAda) {
            $idFavorit = ((int) DB::table('favorit')->max('id_favorit')) + 1;

            DB::table('favorit')->insert([
                'id_favorit' => $idFavorit,
                'id_pengguna' => $pengguna->id_pengguna,
                'id_karya' => $id,
                'tanggal_simpan' => now(),
            ]);
        }

        return back()->with('success', 'Karya berhasil disimpan ke Library.');
    }

    public function hapus($id)
    {
        DB::table('favorit')
            ->where('id_favorit', $id)
            ->where('id_pengguna', auth()->user()->id_pengguna)
            ->delete();

        return back()->with('success', 'Karya dihapus dari Library.');
    }
}
