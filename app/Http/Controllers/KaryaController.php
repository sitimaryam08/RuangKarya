<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\Kategori;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KaryaController extends Controller
{
    private function salinGambarKeFolderPublik(?string $path): void
    {
        if (!$path) {
            return;
        }

        $sumber = Storage::disk('public')->path($path);

        $tujuan = dirname(base_path())
            . DIRECTORY_SEPARATOR . 'storage'
            . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $path);

        if (File::exists($sumber)) {
            File::ensureDirectoryExists(dirname($tujuan));
            File::copy($sumber, $tujuan);
        }
    }

    private function hapusGambarDariSemuaLokasi(?string $path): void
    {
        if (!$path) {
            return;
        }

        Storage::disk('public')->delete($path);

        $tujuan = dirname(base_path())
            . DIRECTORY_SEPARATOR . 'storage'
            . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $path);

        if (File::exists($tujuan)) {
            File::delete($tujuan);
        }
    }

    public function createCerita(Request $request)
    {
        $jenis = strtolower($request->query('jenis', 'cerpen'));

        $kategori = DB::table('kategori')
            ->whereRaw('LOWER(nama_kategori) = ?', [$jenis])
            ->first();

        $genres = DB::table('genre')
            ->where('id_kategori', $kategori->id_kategori)
            ->orderBy('nama_genre')
            ->get();

        if ($jenis === 'puisi') {
            return view('pengguna.create_puisi', compact('jenis', 'genres'));
        }

        return view('pengguna.create_cerpen', compact('jenis', 'genres'));
    }

    private function validasiData(Request $request, bool $draft = false)
    {
        return $request->validate([
            'kategori' => [
                'required',
                Rule::in(['Cerpen', 'Puisi']),
            ],
            'id_genre' => $draft
                ? 'nullable|exists:genre,id_genre'
                : 'required|exists:genre,id_genre',
            'judul' => $draft
                ? 'nullable|string|max:150'
                : 'required|string|max:150',
            'deskripsi' => $draft
                ? 'nullable|string'
                : 'required|string',
            'isi' => $draft
                ? 'nullable|string|max:1000000000'
                : 'required|string|max:1000000000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'hak_cipta' => $draft
                ? 'nullable|string|max:255'
                : 'required|string|max:255',
            'aksi' => 'nullable|in:draft,terbitkan',
        ]);
    }

    public function store(Request $request)
    {
        $pengguna = Auth::user();

        if (!$pengguna) {
            return redirect()->route('login');
        }

        $aksi = $request->input('aksi') === 'draft'
            ? 'draft'
            : 'terbitkan';

        // Status disesuaikan dengan status yang dibaca beranda
        $status = $aksi === 'draft'
            ? 'draft'
            : 'diterbitkan';

        $validated = $this->validasiData(
            $request,
            $aksi === 'draft'
        );

        $kategori = Kategori::where(
            'nama_kategori',
            $validated['kategori']
        )->first();

        if (!$kategori) {
            return back()
                ->withInput()
                ->withErrors([
                    'kategori' => 'Kategori belum tersedia di database.',
                ]);
        }

        if (!empty($validated['id_genre'])) {
            $genreSesuai = DB::table('genre')
                ->where('id_genre', $validated['id_genre'])
                ->where('id_kategori', $kategori->id_kategori)
                ->exists();

            if (!$genreSesuai) {
                return back()->withInput()->withErrors([
                    'id_genre' => 'Genre tidak sesuai dengan kategori cerita.',
                ]);
            }
        }

        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')
                ->store('karya', 'public');

            $this->salinGambarKeFolderPublik($gambarPath);
        }

        try {
            $karya = DB::transaction(function () use (
                $validated,
                $pengguna,
                $kategori,
                $gambarPath,
                $status
            ) {
                $idKarya = ((int) Karya::lockForUpdate()
                    ->max('id_karya')) + 1;

                return Karya::create([
                    'id_karya' => $idKarya,
                    'id_pengguna' => $pengguna->id_pengguna,
                    'id_kategori' => $kategori->id_kategori,
                    'judul' => $validated['judul'] ?? '',
                    'deskripsi' => $validated['deskripsi'] ?? '',
                    'id_genre' => $validated['id_genre'] ?? null,
                    'file_karya' => $gambarPath,
                    'isi' => $validated['isi'] ?? '',
                    'tanggal_upload' => now(),
                    'nama_pencipta' => $pengguna->nama,
                    'hak_cipta' => $validated['hak_cipta']
                        ?? ('© ' . date('Y') . ' ' . $pengguna->nama),
                    'status' => $status,
                ]);
            });
        } catch (\Throwable $e) {
            if ($gambarPath) {
                $this->hapusGambarDariSemuaLokasi($gambarPath);
            }

            throw $e;
        }

        if ($aksi === 'draft') {
            return redirect()
                ->route('karya.draft')
                ->with('success', 'Cerita berhasil disimpan ke draft.');
        }

        return redirect()
            ->route('karya.show', $karya->id_karya)
            ->with('success', 'Cerita berhasil diterbitkan!');
    }

    public function drafts()
    {
        $pengguna = Auth::user();

        $drafts = Karya::with('kategori')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->where('status', 'draft')
            ->orderByDesc('tanggal_upload')
            ->get();

        return view('pengguna.draft', compact('drafts'));
    }

    public function editDraft(Karya $karya)
    {
        $pengguna = Auth::user();

        abort_unless(
            $pengguna &&
            $karya->id_pengguna == $pengguna->id_pengguna &&
            $karya->status === 'draft',
            403
        );

        $karya->load('kategori');

        $jenis = strtolower(
            $karya->kategori->nama_kategori ?? 'cerpen'
        );

        $kategori = Kategori::whereRaw(
            'LOWER(nama_kategori) = ?',
            [$jenis]
        )->first();

        $genres = collect();

        if ($kategori) {
            $genres = DB::table('genre')
                ->where('id_kategori', $kategori->id_kategori)
                ->orderBy('nama_genre')
                ->get();
        }

        if ($jenis === 'puisi') {
            return view('pengguna.create_puisi', compact('karya', 'jenis', 'genres'));
        }

        return view('pengguna.create_cerpen', compact('karya', 'jenis', 'genres'));
    }

    public function updateDraft(Request $request, Karya $karya)
    {
        $pengguna = Auth::user();

        abort_unless(
            $pengguna &&
            $karya->id_pengguna == $pengguna->id_pengguna &&
            $karya->status === 'draft',
            403
        );

        $aksi = $request->input('aksi') === 'draft'
            ? 'draft'
            : 'terbitkan';

        // Status disesuaikan dengan status yang dibaca beranda
        $status = $aksi === 'draft'
            ? 'draft'
            : 'diterbitkan';

        $validated = $this->validasiData(
            $request,
            $aksi === 'draft'
        );

        $kategori = Kategori::where(
            'nama_kategori',
            $validated['kategori']
        )->first();

        if (!$kategori) {
            return back()
                ->withInput()
                ->withErrors([
                    'kategori' => 'Kategori belum tersedia di database.',
                ]);
        }

        $gambarLama = $karya->file_karya;
        $gambarBaru = $gambarLama;

        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('karya', 'public');

            $this->salinGambarKeFolderPublik($gambarBaru);
        }

        try {
            DB::transaction(function () use (
                $karya,
                $validated,
                $pengguna,
                $kategori,
                $gambarBaru,
                $status
            ) {
                $karya->update([
                    'id_kategori' => $kategori->id_kategori,
                    'judul' => $validated['judul'] ?? '',
                    'deskripsi' => $validated['deskripsi'] ?? '',
                    'id_genre' => $validated['id_genre'] ?? null,
                    'file_karya' => $gambarBaru,
                    'isi' => $validated['isi'] ?? '',
                    'tanggal_upload' => now(),
                    'nama_pencipta' => $pengguna->nama,
                    'hak_cipta' => $validated['hak_cipta']
                        ?? ('© ' . date('Y') . ' ' . $pengguna->nama),
                    'status' => $status,
                ]);
            });
        } catch (\Throwable $e) {
            if ($gambarBaru && $gambarBaru !== $gambarLama) {
                $this->hapusGambarDariSemuaLokasi($gambarBaru);
            }

            throw $e;
        }

        if ($gambarBaru !== $gambarLama && $gambarLama) {
            $this->hapusGambarDariSemuaLokasi($gambarLama);
        }

        if ($aksi === 'draft') {
            return redirect()
                ->route('karya.draft')
                ->with('success', 'Draft berhasil diperbarui.');
        }

        return redirect()
            ->route('karya.show', $karya->id_karya)
            ->with('success', 'Cerita berhasil diterbitkan!');
    }

    public function destroy(Karya $karya)
    {
        $pengguna = Auth::user();

        abort_unless(
            $pengguna &&
            $karya->id_pengguna == $pengguna->id_pengguna,
            403
        );

        DB::transaction(function () use ($karya) {
            DB::table('komentar')
                ->where('id_karya', $karya->id_karya)
                ->delete();

            DB::table('likes')
                ->where('id_karya', $karya->id_karya)
                ->delete();

            DB::table('favorit')
                ->where('id_karya', $karya->id_karya)
                ->delete();

            $karya->delete();
        });

        if ($karya->file_karya) {
            $this->hapusGambarDariSemuaLokasi($karya->file_karya);
        }

        return redirect()
            ->route('home')
            ->with('success', 'Karya berhasil dihapus.');
    }

    public function toggleLike(Karya $karya)
    {
        $idPengguna = Auth::user()->id_pengguna;

        $like = DB::table('likes')
            ->where('id_karya', $karya->id_karya)
            ->where('id_pengguna', $idPengguna)
            ->first();

        if ($like) {
            DB::table('likes')
                ->where('id_karya', $karya->id_karya)
                ->where('id_pengguna', $idPengguna)
                ->delete();

            $pesan = 'Like berhasil dibatalkan.';
        } else {
            $idLike = ((int) DB::table('likes')
                ->lockForUpdate()
                ->max('id_like')) + 1;

            DB::table('likes')->insert([
                'id_like' => $idLike,
                'id_pengguna' => $idPengguna,
                'id_karya' => $karya->id_karya,
                'tanggal_like' => now(),
            ]);

            $pesan = 'Karya berhasil disukai.';
        }

        return back()->with('success', $pesan);
    }

    public function toggleFavorit(Karya $karya)
    {
        $idPengguna = Auth::user()->id_pengguna;

        $favorit = DB::table('favorit')
            ->where('id_karya', $karya->id_karya)
            ->where('id_pengguna', $idPengguna)
            ->first();

        if ($favorit) {
            DB::table('favorit')
                ->where('id_karya', $karya->id_karya)
                ->where('id_pengguna', $idPengguna)
                ->delete();

            $pesan = 'Karya dihapus dari simpanan.';
        } else {
            $idFavorit = ((int) DB::table('favorit')
                ->lockForUpdate()
                ->max('id_favorit')) + 1;

            DB::table('favorit')->insert([
                'id_favorit' => $idFavorit,
                'id_pengguna' => $idPengguna,
                'id_karya' => $karya->id_karya,
                'tanggal_simpan' => now(),
            ]);

            $pesan = 'Karya berhasil disimpan.';
        }

        return back()->with('success', $pesan);
    }

    public function storeKomentar(Request $request, Karya $karya)
    {
        $validated = $request->validate([
            'isi_komentar' => 'required|string|max:2000',
        ]);

        $idKomentar = ((int) DB::table('komentar')
            ->lockForUpdate()
            ->max('id_komentar')) + 1;

        DB::table('komentar')->insert([
            'id_komentar' => $idKomentar,
            'id_pengguna' => Auth::user()->id_pengguna,
            'id_karya' => $karya->id_karya,
            'isi_komentar' => $validated['isi_komentar'],
            'tanggal_komentar' => now(),
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    public function show(Karya $karya)
    {
        if ($karya->status === 'draft') {
            abort_unless(
                Auth::check() &&
                Auth::user()->id_pengguna == $karya->id_pengguna,
                404
            );
        }

        $karya->load(['pengguna', 'kategori']);

        return view('galeri.show', compact('karya'));
    }

    public function hapusDraft($id_karya)
    {
        $draft = \App\Models\Karya::where('id_karya', $id_karya)
            ->where('id_pengguna', auth()->user()->id_pengguna)
            ->where('status', 'draft')
            ->firstOrFail();

        $gambarDraft = $draft->file_karya;

        $draft->delete();

        if ($gambarDraft) {
            $this->hapusGambarDariSemuaLokasi($gambarDraft);
        }

        return redirect()->back()->with('success', 'Draft berhasil dihapus.');
    }
}
