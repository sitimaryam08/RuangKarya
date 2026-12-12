<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenggunaController extends Controller
{
    public function dashboard()
    {
        $pengguna = auth()->user();
        $idPengguna = $pengguna->id_pengguna;

        // Tahun yang dipilih pada dashboard
        $tahun = request('tahun', now()->year);

        // Total karya pengguna
        $totalKarya = Karya::where('id_pengguna', $idPengguna)->count();

        // Total like pada seluruh karya pengguna
        $totalLike = DB::table('likes')
            ->join('karya', 'likes.id_karya', '=', 'karya.id_karya')
            ->where('karya.id_pengguna', $idPengguna)
            ->count();

        // Total komentar pada seluruh karya pengguna
        $totalKomentar = DB::table('komentar')
            ->join('karya', 'komentar.id_karya', '=', 'karya.id_karya')
            ->where('karya.id_pengguna', $idPengguna)
            ->count();

        // Total karya yang disimpan pengguna lain
        $totalFavorit = DB::table('favorit')
            ->join('karya', 'favorit.id_karya', '=', 'karya.id_karya')
            ->where('karya.id_pengguna', $idPengguna)
            ->count();

        // Total seluruh interaksi
        $totalInteraksi = $totalLike + $totalKomentar + $totalFavorit;

        // Karya terbaru
        $karyaTerbaru = Karya::where('id_pengguna', $idPengguna)
            ->orderByDesc('tanggal_upload')
            ->take(5)
            ->get();

        // Perkembangan karya selama 7 hari terakhir
        $labels = collect(range(6, 0))->map(function ($hari) {
            return now()->subDays($hari)->format('Y-m-d');
        });

        $tanggalMulai = now()->subDays(6)->startOfDay();

        $jumlahHarian = Karya::where('id_pengguna', $idPengguna)
            ->where('tanggal_upload', '>=', $tanggalMulai)
            ->selectRaw('DATE(tanggal_upload) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $dataKarya = $labels->map(function ($tanggal) use ($jumlahHarian) {
            return (int) ($jumlahHarian[$tanggal] ?? 0);
        });

        $labelsGrafik = $labels->map(function ($tanggal) {
            return Carbon::parse($tanggal)->format('d M');
        });

        // Jumlah karya per bulan berdasarkan tahun yang dipilih
        $grafikBulanan = collect(range(1, 12))->map(function ($bulan) use ($idPengguna, $tahun) {
            return Karya::where('id_pengguna', $idPengguna)
                ->whereYear('tanggal_upload', $tahun)
                ->whereMonth('tanggal_upload', $bulan)
                ->count();
        });

        // Jumlah karya berdasarkan kategori
        $dataKategori = Karya::where('id_pengguna', $idPengguna)
            ->select('id_kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('id_kategori')
            ->with('kategori')
            ->get();

        // Lima karya dengan interaksi terbanyak
        $karyaTerpopuler = Karya::where('karya.id_pengguna', $idPengguna)
            ->select('karya.*')
            ->selectSub(function ($query) {
                $query->from('likes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('likes.id_karya', 'karya.id_karya');
            }, 'likes_count')
            ->selectSub(function ($query) {
                $query->from('komentar')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('komentar.id_karya', 'karya.id_karya');
            }, 'komentar_count')
            ->selectSub(function ($query) {
                $query->from('favorit')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('favorit.id_karya', 'karya.id_karya');
            }, 'favorits_count')
            ->orderByRaw('(likes_count + komentar_count + favorits_count) DESC')
            ->take(5)
            ->get();

        // Jumlah karya yang dibuat pada tahun yang dipilih
        $karyaTahunIni = Karya::where('id_pengguna', $idPengguna)
            ->whereYear('tanggal_upload', $tahun)
            ->count();

        return view('pengguna.dashboard', compact(
            'totalKarya',
            'totalLike',
            'totalKomentar',
            'totalFavorit',
            'totalInteraksi',
            'karyaTerbaru',
            'labelsGrafik',
            'dataKarya',
            'tahun',
            'dataKategori',
            'grafikBulanan',
            'karyaTerpopuler',
            'karyaTahunIni'
        ));
    }
}