
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($karya) ? 'Edit Puisi' : 'Tulis Puisi' }} - Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --maroon: #8e1c1c;
            --dark: #893a3a;
            --pink: #fff0f0;
            --background: #fcfafb;
            --white: #ffffff;
            --text: #30252b;
            --muted: #8b7e85;
            --border: #eee6e9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        button, input, textarea, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* HEADER */
        header {
            min-height: 95px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 12px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: var(--maroon);
            line-height: 1.2;
        }

        .brand small {
            display: block;
            margin-top: 5px;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 400;
            color: var(--muted);
        }

        .back-link {
            color: var(--dark);
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-link:hover {
            color: var(--maroon);
        }

        /* CONTAINER */
        .container {
            max-width: 950px;
            margin: 50px auto;
            padding: 0 20px;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 40px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--maroon);
            margin-bottom: 7px;
        }

        .section-desc {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label,
        .editor-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .required {
            color: var(--maroon);
        }

        .form-control {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            background: white;
            color: var(--text);
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(142, 28, 28, .06);
        }

        textarea.form-control {
            resize: vertical;
            line-height: 1.7;
        }

        .description {
            min-height: 100px;
        }

        .hint {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 8px;
        }

        /* AREA PUISI */
        .poem-area {
            background: var(--pink);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        .poem-area label {
            color: var(--maroon);
        }

        .poem-text {
            min-height: 350px;
            background: white;
            border: 1px solid var(--border);
            padding: 20px;
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            line-height: 2;
        }

        .poem-text::placeholder {
            color: #b8a5a5;
            font-style: italic;
        }

        /* UPLOAD COVER */
        .upload-box {
            border: 1.5px dashed #d9bfc5;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            background: #fffdfd;
            cursor: pointer;
            display: block;
        }

        .upload-box:hover {
            background: var(--pink);
        }

        .upload-box i {
            font-size: 28px;
            color: var(--maroon);
            margin-bottom: 12px;
        }

        .upload-box p {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .upload-box strong {
            color: var(--maroon);
        }

        #preview {
            display: none;
            max-width: 100%;
            max-height: 250px;
            object-fit: contain;
            border-radius: 8px;
            margin: 15px auto 0;
        }

        /* HAK CIPTA */
        .copyright-box {
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fffafb;
        }

        /* ERROR */
        .error-message {
            color: #c62828;
            font-size: 12px;
            margin-top: 6px;
        }

        /* BUTTON */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }

        .btn {
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .2s;
        }

        .btn-draft {
            background: white;
            color: var(--maroon);
            border: 1px solid var(--maroon);
        }

        .btn-draft:hover {
            background: var(--pink);
        }

        .btn-publish {
            background: var(--maroon);
            color: white;
            border: 1px solid var(--maroon);
        }

        .btn-publish:hover {
            background: var(--dark);
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            header {
                min-height: 75px;
                padding: 10px 18px;
            }

            .brand {
                font-size: 21px;
            }

            .brand small {
                font-size: 9px;
            }

            .back-link {
                font-size: 13px;
            }

            .container {
                margin: 25px auto;
                padding: 0 13px;
            }

            .form-card {
                padding: 22px 17px;
            }

            .section-title {
                font-size: 23px;
            }

            .poem-area {
                padding: 15px;
            }

            .poem-text {
                min-height: 280px;
                padding: 14px;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $isEdit = isset($karya) && $karya;
@endphp

<!-- HEADER -->
<header>
    <a href="{{ route('home') }}" class="brand">
        Ruang Karya
        <small>Galeri Digital cerita</small>
    </a>

    <a href="{{ route('home') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</header>

<!-- CONTENT -->
<main class="container">

    <div class="form-card">

        <h2 class="section-title">
            {{ $isEdit ? 'Edit Puisi' : 'Informasi Puisi' }}
        </h2>

        <p class="section-desc">
            Lengkapi informasi dasar sebelum menulis puisimu.
        </p>

        @if ($errors->any())
            <div style="background:#fff0f0; padding:15px; border-radius:8px; margin-bottom:20px;">
                <strong style="color:#c62828;">Periksa kembali data berikut:</strong>

                @foreach ($errors->all() as $error)
                    <div class="error-message">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ $isEdit ? route('karya.draft.update', $karya->id_karya) : route('karya.store') }}"
            method="POST"
            enctype="multipart/form-data"
            id="formPuisi"
        >
            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <input type="hidden" name="kategori" value="Puisi">
            <input type="hidden" name="aksi" id="aksi" value="draft">

            <!-- JUDUL -->
            <div class="form-group">
                <label for="judul">
                    Judul Puisi <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    class="form-control"
                    placeholder="Contoh: Di Balik Senja"
                    value="{{ old('judul', $karya->judul ?? '') }}"
                >

                @error('judul')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <!-- GENRE -->
            <div class="form-group">
                <label for="id_genre">
                    Genre Puisi <span class="required">*</span>
                </label>

                <select name="id_genre" id="id_genre" class="form-control">
                    <option value="">Pilih Genre Puisi</option>

                    @forelse ($genres as $genre)
                        <option
                            value="{{ $genre->id_genre }}"
                            {{ old('id_genre', $karya->id_genre ?? '') == $genre->id_genre ? 'selected' : '' }}
                        >
                            {{ $genre->nama_genre }}
                        </option>
                    @empty
                        <option value="" disabled>Genre belum tersedia</option>
                    @endforelse
                </select>

                @error('id_genre')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <!-- DESKRIPSI -->
            <div class="form-group">
                <label for="deskripsi">
                    Deskripsi Puisi <span class="required">*</span>
                </label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    class="form-control description"
                    placeholder="Ceritakan sedikit tentang makna atau isi puisimu..."
                >{{ old('deskripsi', $karya->deskripsi ?? '') }}</textarea>

                @error('deskripsi')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <!-- SAMPUL -->
            <div class="form-group">
                <label>
                    Gambar Sampul
                    <span style="font-weight:400;color:var(--muted);">(Opsional)</span>
                </label>

                <label for="gambar" class="upload-box">
                    <i class="fa-regular fa-image"></i>

                    <p><strong>Pilih gambar</strong> untuk sampul puisimu</p>

                    <span class="hint">
                        JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                    </span>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        accept="image/jpeg,image/png,image/webp"
                        hidden
                    >

                    <img
                        id="preview"
                        src="{{ $isEdit && !empty($karya->file_karya) ? asset('storage/' . $karya->file_karya) : '' }}"
                        alt="Preview sampul"
                        style="{{ $isEdit && !empty($karya->file_karya) ? 'display:block;' : '' }}"
                    >
                </label>

                @error('gambar')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <!-- ISI PUISI -->
            <div class="form-group">
                <div class="poem-area">

                    <label for="isi">
                        Isi Puisi <span class="required">*</span>
                    </label>

                    <textarea
                        name="isi"
                        id="isi"
                        class="form-control poem-text"
                        placeholder="Tuliskan bait pertamamu di sini...

Biarkan kata-kata mengalir,
seperti hujan yang turun perlahan.
Tak perlu terburu-buru,
temukan makna di setiap barisan."
                    >{{ old('isi', $karya->isi ?? '') }}</textarea>

                    <span class="hint">
                        <i class="fa-solid fa-lightbulb"></i>
                        Gunakan Enter untuk memisahkan bait puisimu.
                    </span>

                    @error('isi')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>
            </div>

            <!-- HAK CIPTA -->
            <div class="form-group">
                <div class="copyright-box">

                    <label for="hak_cipta">
                        Hak Cipta
                    </label>

                    <input
                        type="text"
                        name="hak_cipta"
                        id="hak_cipta"
                        class="form-control"
                        value="{{ old('hak_cipta', $karya->hak_cipta ?? ('© ' . date('Y') . ' ' . (auth()->user()->nama ?? ''))) }}"
                        placeholder="Masukkan keterangan hak cipta"
                    >

                    <span class="hint">
                        Pastikan puisi merupakan karya milikmu atau memiliki izin penggunaan.
                    </span>

                    @error('hak_cipta')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>
            </div>

            <!-- TOMBOL -->
            <div class="form-actions">

                <button
                    type="submit"
                    class="btn btn-draft"
                    onclick="setAksi('draft')"
                >
                    <i class="fa-regular fa-floppy-disk"></i>
                    Simpan Draft
                </button>

                <button
                    type="submit"
                    class="btn btn-publish"
                    onclick="setAksi('terbitkan')"
                >
                    <i class="fa-solid fa-paper-plane"></i>
                    Terbitkan Puisi
                </button>

            </div>

        </form>
    </div>

</main>

<script>
    // Menentukan aksi form
    function setAksi(aksi) {
        document.getElementById('aksi').value = aksi;
    }

    // Preview gambar sampul
    document.getElementById('gambar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            this.value = '';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });

    // Validasi sebelum menerbitkan puisi
    document.getElementById('formPuisi').addEventListener('submit', function(event) {
        const aksi = document.getElementById('aksi').value;

        if (aksi === 'terbitkan') {
            const judul = document.getElementById('judul').value.trim();
            const genre = document.getElementById('id_genre').value;
            const deskripsi = document.getElementById('deskripsi').value.trim();
            const isi = document.getElementById('isi').value.trim();

            if (!judul || !genre || !deskripsi || !isi) {
                event.preventDefault();
                alert('Lengkapi judul, genre, deskripsi, dan isi puisi sebelum menerbitkan.');
            }
        }
    });
</script>

</body>
</html>
