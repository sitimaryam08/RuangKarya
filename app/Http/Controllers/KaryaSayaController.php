<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KaryaSayaController extends Controller
{
    // ==========================================
    // MENAMPILKAN DAFTAR KARYA SAYA
    // ==========================================
    public function index(Request $request)
    {
        $pengguna = auth()->user();
        $kategori = $request->query('kategori');

        $query = DB::table('karya')
            ->leftJoin(
                'kategori',
                'karya.id_kategori',
                '=',
                'kategori.id_kategori'
            )
            ->where('karya.id_pengguna', $pengguna->id_pengguna)
            ->select(
                'karya.*',
                'kategori.nama_kategori'
            )

            // NAMA GENRE
            ->selectSub(function ($query) {
                $query->from('genre')
                    ->select('nama_genre')
                    ->whereColumn(
                        'genre.id_genre',
                        'karya.id_genre'
                    )
                    ->limit(1);
            }, 'nama_genre')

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

            // JUMLAH FAVORIT
            ->selectSub(function ($query) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'favorit.id_karya',
                        'karya.id_karya'
                    );
            }, 'favorits_count')

            // STATUS LIKE PENGGUNA
            ->selectSub(function ($query) use ($pengguna) {
                $query->from('likes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'likes.id_karya',
                        'karya.id_karya'
                    )
                    ->where(
                        'likes.id_pengguna',
                        $pengguna->id_pengguna
                    );
            }, 'sudah_dilike')

            // STATUS FAVORIT PENGGUNA
            ->selectSub(function ($query) use ($pengguna) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'favorit.id_karya',
                        'karya.id_karya'
                    )
                    ->where(
                        'favorit.id_pengguna',
                        $pengguna->id_pengguna
                    );
            }, 'sudah_disimpan');

        // FILTER KATEGORI
        if ($kategori) {
            $query->where(
                'kategori.nama_kategori',
                $kategori
            );
        }

        // DAFTAR KARYA
        $karyas = $query
            ->orderByDesc('karya.tanggal_upload')
            ->get();

        // DAFTAR KATEGORI
        $kategoris = DB::table('kategori')->get();

        return view('pengguna.karya_saya', compact(
            'karyas',
            'kategoris',
            'kategori'
        ));
    }


    // ==========================================
    // MENAMPILKAN FORM EDIT KARYA
    // ==========================================
    public function edit($id)
    {
        $pengguna = auth()->user();

        // AMBIL KARYA DAN NAMA KATEGORI
        $karya = DB::table('karya')
            ->leftJoin(
                'kategori',
                'karya.id_kategori',
                '=',
                'kategori.id_kategori'
            )
            ->where('karya.id_karya', $id)
            ->where(
                'karya.id_pengguna',
                $pengguna->id_pengguna
            )
            ->select(
                'karya.*',
                'kategori.nama_kategori'
            )
            ->first();

        if (!$karya) {
            return redirect()
                ->route('karya.saya')
                ->with('error', 'Karya tidak ditemukan.');
        }

        // DAFTAR KATEGORI
        $kategoris = DB::table('kategori')->get();

        // DAFTAR GENRE SESUAI KATEGORI KARYA
        $genres = DB::table('genre')
            ->where('id_kategori', $karya->id_kategori)
            ->get();

        // TAMPILKAN HALAMAN EDIT
        return view('pengguna.edit_karya', compact(
            'karya',
            'kategoris',
            'genres'
        ));
    }


    // ==========================================
    // MENYIMPAN PERUBAHAN KARYA
    // ==========================================
    public function update(Request $request, $id)
    {
        $pengguna = auth()->user();

        // CEK KEPEMILIKAN KARYA
        $karya = DB::table('karya')
            ->where('id_karya', $id)
            ->where(
                'id_pengguna',
                $pengguna->id_pengguna
            )
            ->first();

        if (!$karya) {
            return redirect()
                ->route('karya.saya')
                ->with('error', 'Karya tidak ditemukan.');
        }

        // VALIDASI
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'isi' => 'required|string',
            'id_genre' => 'nullable|exists:genre,id_genre',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // DATA YANG DIPERBARUI
        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'isi' => $request->isi,
            'id_genre' => $request->id_genre,
        ];

        // JIKA PENGGUNA MENGGANTI GAMBAR
        if ($request->hasFile('gambar')) {

            // HAPUS GAMBAR LAMA
            if (!empty($karya->file_karya)) {
                Storage::disk('public')->delete(
                    $karya->file_karya
                );
            }

            // SIMPAN GAMBAR BARU
            $data['file_karya'] = $request
                ->file('gambar')
                ->store('karya', 'public');
        }

        // UPDATE DATABASE
        DB::table('karya')
            ->where('id_karya', $id)
            ->where(
                'id_pengguna',
                $pengguna->id_pengguna
            )
            ->update($data);

        return redirect()
            ->route('karya.saya')
            ->with('success', 'Karya berhasil diperbarui.');
    }


    // ==========================================
    // MENGHAPUS KARYA
    // ==========================================
    public function destroy($id)
    {
        $pengguna = auth()->user();

        $karya = DB::table('karya')
            ->where('id_karya', $id)
            ->where(
                'id_pengguna',
                $pengguna->id_pengguna
            )
            ->first();

        if (!$karya) {
            return redirect()
                ->route('karya.saya')
                ->with('error', 'Karya tidak ditemukan.');
        }

        // HAPUS DATA LIKE
        DB::table('likes')
            ->where('id_karya', $id)
            ->delete();

        // HAPUS DATA KOMENTAR
        DB::table('komentar')
            ->where('id_karya', $id)
            ->delete();

        // HAPUS DATA FAVORIT
        DB::table('favorit')
            ->where('id_karya', $id)
            ->delete();

        // HAPUS DATA KARYA
        DB::table('karya')
            ->where('id_karya', $id)
            ->where(
                'id_pengguna',
                $pengguna->id_pengguna
            )
            ->delete();

        return redirect()
            ->route('karya.saya')
            ->with('success', 'Karya berhasil dihapus.');
    }
}
