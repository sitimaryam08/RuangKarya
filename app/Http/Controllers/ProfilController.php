<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        $pengguna = Auth::user();

        return view('pengguna.pengaturan_pengguna', compact('pengguna'));
    }

    public function update(Request $request)
    {
        $pengguna = Auth::user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')
                    ->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('pengguna', 'email')
                    ->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'bio' => ['nullable', 'string', 'max:500'],
            'foto_profile' => ['nullable', 'image', 'max:2048'],
        ]);

        $fotoLama = $pengguna->foto_profile;
        $fotoBaru = null;

        if ($request->hasFile('foto_profile')) {
            $fotoBaru = $request->file('foto_profile')
                ->store('profil', 'public');

            if (!$fotoBaru) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'foto_profile' => 'Foto profil gagal disimpan.',
                    ]);
            }
        }

        $pengguna->nama = $validated['nama'];
        $pengguna->username = $validated['username'];
        $pengguna->email = $validated['email'];
        $pengguna->bio = $validated['bio'] ?? null;

        if ($fotoBaru) {
            $pengguna->foto_profile = $fotoBaru;
        }

        try {
            $pengguna->save();
        } catch (\Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }

        if ($fotoBaru && $fotoLama && $fotoLama !== 'default.png') {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('profil.show')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function showMine()
    {
        $pengguna = Auth::user();

        return $this->showProfile($pengguna->id_pengguna);
    }

    public function show($id_pengguna)
    {
        $pengguna = Pengguna::findOrFail($id_pengguna);

        return $this->showProfile($pengguna->id_pengguna);
    }

    private function showProfile($id_pengguna)
    {
        $pengguna = Pengguna::findOrFail($id_pengguna);
        $penggunaLogin = Auth::user();

        $isFollowedBy = DB::table('pengikut')
            ->where('id_pengikut', $pengguna->id_pengguna)
            ->where('id_diikuti', $penggunaLogin->id_pengguna)
            ->exists();

        // ==========================================
        // MENGHITUNG JUMLAH KARYA
        // ==========================================

        $semuaKarya = Karya::where(
            'id_pengguna',
            $pengguna->id_pengguna
        );

        $jumlahKarya = (clone $semuaKarya)->count();

        $jumlahCerpen = (clone $semuaKarya)
            ->whereHas('kategori', function ($query) {
                $query->where('nama_kategori', 'Cerpen');
            })
            ->count();

        $jumlahPuisi = (clone $semuaKarya)
            ->whereHas('kategori', function ($query) {
                $query->where('nama_kategori', 'Puisi');
            })
            ->count();

        // ==========================================
        // TAB PROFIL
        // ==========================================

        $tabAktif = request()->query('tab', 'semua');

        $tabDiizinkan = ['semua', 'cerpen', 'puisi'];

        if (!in_array($tabAktif, $tabDiizinkan, true)) {
            $tabAktif = 'semua';
        }

        // ==========================================
        // MENGAMBIL KARYA DAN NAMA GENRE
        // ==========================================

        $query = Karya::query()

            // Mengambil nama genre langsung dari tabel genre.
            ->leftJoin(
                'genre as g',
                'karya.id_genre',
                '=',
                'g.id_genre'
            )

            // Mengambil seluruh kolom karya dan nama genre.
            ->select(
                'karya.*',
                'g.nama_genre as nama_genre'
            )

            // Relasi kategori tetap digunakan.
            ->with(['kategori'])

            // Menghitung jumlah like, komentar, dan favorit.
            ->withCount([
                'likes',
                'komentars as komentar_count',
                'favorits',
            ])

            // Mengecek apakah karya sudah disukai pengguna login.
            ->withExists([
                'likes as sudah_dilike' => function ($likeQuery) use ($penggunaLogin) {
                    $likeQuery->where(
                        'id_pengguna',
                        $penggunaLogin->id_pengguna
                    );
                },

                // Mengecek apakah karya sudah disimpan pengguna login.
                'favorits as sudah_disimpan' => function ($favoritQuery) use ($penggunaLogin) {
                    $favoritQuery->where(
                        'id_pengguna',
                        $penggunaLogin->id_pengguna
                    );
                },
            ])

            // Mengambil karya milik kreator yang sedang dilihat.
            ->where(
                'karya.id_pengguna',
                $pengguna->id_pengguna
            );

        // ==========================================
        // FILTER KATEGORI BERDASARKAN TAB
        // ==========================================

        if ($tabAktif === 'cerpen') {
            $query->whereHas('kategori', function ($kategori) {
                $kategori->where('nama_kategori', 'Cerpen');
            });
        } elseif ($tabAktif === 'puisi') {
            $query->whereHas('kategori', function ($kategori) {
                $kategori->where('nama_kategori', 'Puisi');
            });
        }

        // ==========================================
        // PAGINATION
        // ==========================================

        $karyas = $query
            ->orderByDesc('karya.tanggal_upload')
            ->paginate(12)
            ->withQueryString();

        // ==========================================
        // DAFTAR FOLLOWERS
        // ==========================================

        $daftarFollowers = Pengguna::join(
            'pengikut',
            'pengguna.id_pengguna',
            '=',
            'pengikut.id_pengikut'
        )
            ->where('pengikut.id_diikuti', $pengguna->id_pengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.username',
                'pengguna.foto_profile'
            )
            ->orderBy('pengguna.nama')
            ->get();

        // ==========================================
        // DAFTAR FOLLOWING
        // ==========================================

        $daftarFollowing = Pengguna::join(
            'pengikut',
            'pengguna.id_pengguna',
            '=',
            'pengikut.id_diikuti'
        )
            ->where('pengikut.id_pengikut', $pengguna->id_pengguna)
            ->select(
                'pengguna.id_pengguna',
                'pengguna.nama',
                'pengguna.username',
                'pengguna.foto_profile'
            )
            ->orderBy('pengguna.nama')
            ->get();

        // ==========================================
        // JUMLAH FOLLOWERS DAN FOLLOWING
        // ==========================================

        $followers = $daftarFollowers->count();
        $following = $daftarFollowing->count();

        // ==========================================
        // STATUS FOLLOW PENGGUNA LOGIN
        // ==========================================

        $semuaIdAkun = $daftarFollowers
            ->pluck('id_pengguna')
            ->merge($daftarFollowing->pluck('id_pengguna'))
            ->unique()
            ->values();

        $idYangDiikutiLogin = DB::table('pengikut')
            ->where('id_pengikut', $penggunaLogin->id_pengguna)
            ->whereIn('id_diikuti', $semuaIdAkun)
            ->pluck('id_diikuti')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($daftarFollowers as $akun) {
            $akun->is_following = in_array(
                (int) $akun->id_pengguna,
                $idYangDiikutiLogin,
                true
            );
        }

        foreach ($daftarFollowing as $akun) {
            $akun->is_following = in_array(
                (int) $akun->id_pengguna,
                $idYangDiikutiLogin,
                true
            );
        }

        // ==========================================
        // MENGECEK PEMILIK PROFIL
        // ==========================================

        $isOwnProfile = (int) $penggunaLogin->id_pengguna
            === (int) $pengguna->id_pengguna;

        $isFollowing = false;

        if (!$isOwnProfile) {
            $isFollowing = DB::table('pengikut')
                ->where('id_pengikut', $penggunaLogin->id_pengguna)
                ->where('id_diikuti', $pengguna->id_pengguna)
                ->exists();
        }

        // ==========================================
        // MENAMPILKAN HALAMAN PROFIL
        // ==========================================

        return view('pengguna.profil_pengguna', compact(
            'pengguna',
            'karyas',
            'followers',
            'following',
            'daftarFollowers',
            'daftarFollowing',
            'isOwnProfile',
            'isFollowing',
            'isFollowedBy',
            'jumlahKarya',
            'jumlahCerpen',
            'jumlahPuisi',
            'tabAktif'
        ));
    }

    // ==========================================
    // FOLLOW
    // ==========================================

    public function follow($id_pengguna)
    {
        $pengikut = Auth::user();
        $target = Pengguna::findOrFail($id_pengguna);

        if (
            (int) $pengikut->id_pengguna ===
            (int) $target->id_pengguna
        ) {
            return back()->with(
                'error',
                'Kamu tidak bisa mengikuti akun sendiri.'
            );
        }

        DB::table('pengikut')->insertOrIgnore([
            'id_pengikut' => $pengikut->id_pengguna,
            'id_diikuti' => $target->id_pengguna,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with(
            'success',
            'Berhasil mengikuti kreator!'
        );
    }

    // ==========================================
    // UNFOLLOW
    // ==========================================

    public function unfollow($id_pengguna)
    {
        $pengguna = Auth::user();

        DB::table('pengikut')
            ->where('id_pengikut', $pengguna->id_pengguna)
            ->where('id_diikuti', $id_pengguna)
            ->delete();

        return back()->with(
            'success',
            'Kamu berhenti mengikuti kreator.'
        );
    }
}
