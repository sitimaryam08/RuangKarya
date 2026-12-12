<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AktivitasController extends Controller
{
    public function index()
    {
        $idPengguna = Auth::id();

        // Aktivitas Like
        $likes = DB::table('likes')
            ->join('karya', 'likes.id_karya', '=', 'karya.id_karya')
            ->join('pengguna', 'likes.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('karya.id_pengguna', $idPengguna)
            ->where('likes.id_pengguna', '!=', $idPengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.foto_profile',
                'karya.judul',
                'likes.tanggal_like as waktu',
                DB::raw("'like' as jenis"),
                DB::raw("NULL as isi")
            )
            ->get();

        // Aktivitas Favorit
        $favorit = DB::table('favorit')
            ->join('karya', 'favorit.id_karya', '=', 'karya.id_karya')
            ->join('pengguna', 'favorit.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('karya.id_pengguna', $idPengguna)
            ->where('favorit.id_pengguna', '!=', $idPengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.foto_profile',
                'karya.judul',
                'favorit.tanggal_simpan as waktu',
                DB::raw("'favorit' as jenis"),
                DB::raw("NULL as isi")
            )
            ->get();

        // Aktivitas Komentar
        $komentar = DB::table('komentar')
            ->join('karya', 'komentar.id_karya', '=', 'karya.id_karya')
            ->join('pengguna', 'komentar.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('karya.id_pengguna', $idPengguna)
            ->where('komentar.id_pengguna', '!=', $idPengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.foto_profile',
                'karya.judul',
                'komentar.tanggal_komentar as waktu',
                DB::raw("'komentar' as jenis"),
                'komentar.isi_komentar as isi'
            )
            ->get();

        // Aktivitas Pengikut Baru
        $pengikut = DB::table('pengikut')
            ->join(
                'pengguna',
                'pengikut.id_pengikut',
                '=',
                'pengguna.id_pengguna'
            )
            ->where('pengikut.id_diikuti', $idPengguna)
            ->where('pengikut.id_pengikut', '!=', $idPengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.foto_profile',
                DB::raw("NULL as judul"),
                'pengikut.created_at as waktu',
                DB::raw("'pengikut' as jenis"),
                DB::raw("NULL as isi")
            )
            ->get();

        // Aktivitas Karya Baru dari Kreator yang Diikuti
        $karyaBaru = DB::table('karya')
            ->join(
                'pengikut',
                'karya.id_pengguna',
                '=',
                'pengikut.id_diikuti'
            )
            ->join(
                'pengguna',
                'karya.id_pengguna',
                '=',
                'pengguna.id_pengguna'
            )
            ->where('pengikut.id_pengikut', $idPengguna)
            ->where('karya.id_pengguna', '!=', $idPengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.foto_profile',
                'karya.judul',
                'karya.tanggal_upload as waktu',
                DB::raw("'karya_baru' as jenis"),
                DB::raw("NULL as isi")
            )
            ->get();

        // Gabungkan Semua Aktivitas
        $aktivitas = $likes
            ->concat($favorit)
            ->concat($komentar)
            ->concat($pengikut)
            ->concat($karyaBaru)
            ->sortByDesc('waktu')
            ->values();

        return view('pengguna.aktivitas', compact('aktivitas'));
    }
}
