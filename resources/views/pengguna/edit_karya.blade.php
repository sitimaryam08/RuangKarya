<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karya - Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --maroon: #8e1c1c;
            --dark: #893a3a;
            --background: #fcfafb;
            --white: #fff;
            --text: #30252b;
            --muted: #8b7e85;
            --border: #eee6e9;
            --pink: #fff0f0;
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

        button {
            font-family: inherit;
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
            transition: .2s;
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
            line-height: 1.7;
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

        .form-group input,
        .form-group textarea,
        .form-group select {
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

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(142, 28, 28, .06);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
            line-height: 1.7;
        }

        .form-group input:disabled {
            background: #faf7f8;
            color: var(--muted);
            cursor: not-allowed;
        }

        .hint {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 8px;
            line-height: 1.6;
        }

        /* UPLOAD COVER */
        .cover-upload {
            border: 1.5px dashed #d9bfc5;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            background: #fffdfd;
        }

        .cover-upload > i {
            font-size: 28px;
            color: var(--maroon);
            margin-bottom: 12px;
        }

        .cover-upload p {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .cover-upload input {
            border: none;
            padding: 5px;
            max-width: 100%;
        }

        .cover-upload input:focus {
            box-shadow: none;
        }

        #preview-container {
            margin-top: 15px;
        }

        #preview-gambar {
            display: block;
            width: 100%;
            max-width: 300px;
            max-height: 250px;
            object-fit: contain;
            border-radius: 8px;
            margin: 0 auto;
        }

        .current-image {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        /* EDITOR TOOLBAR */
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            padding: 10px;
            border: 1px solid var(--border);
            border-bottom: none;
            border-radius: 9px 9px 0 0;
            background: #fffafb;
        }

        .toolbar button,
        .toolbar select {
            height: 34px;
            min-width: 34px;
            padding: 0 9px;
            border: 1px solid transparent;
            border-radius: 5px;
            background: transparent;
            color: var(--text);
        }

        .toolbar button:hover {
            background: var(--pink);
            color: var(--maroon);
        }

        .toolbar select {
            border: 1px solid var(--border);
            background: white;
            font-size: 12px;
        }

        .toolbar input[type="color"] {
            width: 38px;
            height: 34px;
            padding: 3px;
            border: 1px solid var(--border);
            border-radius: 5px;
            cursor: pointer;
        }

        #editor {
            min-height: 350px;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 0 0 9px 9px;
            outline: none;
            background: white;
            font-size: 15px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        #editor:focus {
            border-color: var(--maroon);
        }

        #editor:empty::before {
            content: "Mulailah menuliskan karyamu di sini...";
            color: #b9adb3;
        }

        #editor img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 12px 0;
        }

        /* ERROR */
        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 6px;
        }

        /* BUTTON */
        .bottom-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }

        .bottom-actions a,
        .bottom-actions button {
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

        .bottom-cancel {
            background: white;
            color: var(--maroon);
            border: 1px solid var(--maroon);
        }

        .bottom-cancel:hover {
            background: var(--pink);
        }

        .bottom-save {
            background: var(--maroon);
            color: white;
            border: 1px solid var(--maroon);
        }

        .bottom-save:hover {
            background: var(--dark);
            transform: translateY(-1px);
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

            #editor {
                min-height: 280px;
                padding: 14px;
            }

            .toolbar {
                gap: 3px;
                padding: 8px;
            }

            .toolbar button {
                min-width: 32px;
                padding: 0 7px;
            }

            .bottom-actions {
                flex-direction: column-reverse;
            }

            .bottom-actions a,
            .bottom-actions button {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .brand {
                font-size: 19px;
            }

            .back-link {
                font-size: 12px;
            }

            .form-card {
                padding: 20px 14px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>
    <a href="{{ route('home') }}" class="brand">
        Ruang Karya
        <small>Galeri Digital cerita</small>
    </a>

    <a href="{{ route('karya.saya') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</header>

<!-- CONTENT -->
<main class="container">

    <div class="form-card">

        <h2 class="section-title">Edit Karya</h2>

        <p class="section-desc">
            Perbarui informasi dan isi karyamu agar tetap menjadi tulisan terbaik.
        </p>

        @if ($errors->any())
            <div style="background:#fff0f0; padding:15px; border-radius:8px; margin-bottom:20px;">
                <strong style="color:#c62828;">Periksa kembali data berikut:</strong>

                @foreach ($errors->all() as $error)
                    <div class="error">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ route('karya.update', $karya->id_karya) }}"
            method="POST"
            enctype="multipart/form-data"
            id="formEditKarya"
        >
            @csrf
            @method('PUT')

            <!-- INFORMASI KARYA -->

            <div class="form-group">
                <label for="judul">
                    Judul Karya <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    placeholder="Masukkan judul karyamu..."
                    value="{{ old('judul', $karya->judul) }}"
                    required
                >

                @error('judul')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <!-- KATEGORI DAN GENRE -->

            <div class="form-group">
                <label for="kategori">Kategori</label>

                <input
                    type="text"
                    id="kategori"
                    value="{{ $karya->nama_kategori ?? '-' }}"
                    disabled
                >

                <span class="hint">
                    Kategori tidak dapat diubah.
                </span>
            </div>

            <div class="form-group">
                <label for="id_genre">Genre</label>

                <select name="id_genre" id="id_genre">
                    <option value="">Pilih Genre</option>

                    @forelse ($genres as $genre)
                        <option
                            value="{{ $genre->id_genre }}"
                            {{ old('id_genre', $karya->id_genre) == $genre->id_genre ? 'selected' : '' }}
                        >
                            {{ $genre->nama_genre }}
                        </option>
                    @empty
                        <option value="" disabled>Genre belum tersedia</option>
                    @endforelse
                </select>

                @error('id_genre')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <!-- DESKRIPSI -->

            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat</label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    placeholder="Tuliskan gambaran singkat tentang karyamu..."
                >{{ old('deskripsi', $karya->deskripsi) }}</textarea>

                @error('deskripsi')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <!-- GAMBAR SAMPUL -->

            <div class="form-group">
                <label>Gambar Sampul Karya</label>

                <div class="cover-upload">
                    <i class="fa-regular fa-image"></i>

                    <p>Pilih gambar baru jika ingin mengganti sampul karyamu.</p>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <span class="hint">
                        JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti gambar.
                    </span>

                    <div id="preview-container">
                        @if (!empty($karya->file_karya))
                            <p class="current-image">
                                <i class="fa-regular fa-image"></i>
                                Gambar saat ini:
                            </p>
                        @endif

                        <img
                            id="preview-gambar"
                            src="{{ !empty($karya->file_karya) ? asset('storage/' . $karya->file_karya) : '' }}"
                            alt="Preview gambar karya"
                            style="{{ empty($karya->file_karya) ? 'display:none;' : '' }}"
                        >
                    </div>
                </div>

                @error('gambar')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <!-- ISI KARYA -->

            <div class="form-group">
                <label class="editor-label">
                    Isi Karya <span class="required">*</span>
                </label>

                <div class="toolbar">

                    <button type="button" onclick="formatText('undo')" title="Undo">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>

                    <button type="button" onclick="formatText('redo')" title="Redo">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>

                    <button type="button" onclick="formatText('bold')" title="Bold">
                        <i class="fa-solid fa-bold"></i>
                    </button>

                    <button type="button" onclick="formatText('italic')" title="Italic">
                        <i class="fa-solid fa-italic"></i>
                    </button>

                    <button type="button" onclick="formatText('underline')" title="Underline">
                        <i class="fa-solid fa-underline"></i>
                    </button>

                    <select onchange="formatBlock(this.value); this.value='';">
                        <option value="">Gaya teks</option>
                        <option value="p">Paragraf</option>
                        <option value="h2">Judul besar</option>
                        <option value="h3">Subjudul</option>
                        <option value="blockquote">Kutipan</option>
                    </select>

                    <input
                        type="color"
                        title="Warna teks"
                        onchange="formatText('foreColor', this.value)"
                    >

                    <button type="button" onclick="formatText('insertUnorderedList')" title="Bullet">
                        <i class="fa-solid fa-list-ul"></i>
                    </button>

                    <button type="button" onclick="formatText('insertOrderedList')" title="Nomor">
                        <i class="fa-solid fa-list-ol"></i>
                    </button>

                    <button type="button" onclick="formatText('justifyLeft')" title="Rata kiri">
                        <i class="fa-solid fa-align-left"></i>
                    </button>

                    <button type="button" onclick="formatText('justifyCenter')" title="Rata tengah">
                        <i class="fa-solid fa-align-center"></i>
                    </button>

                    <button type="button" onclick="insertLink()" title="Tambah tautan">
                        <i class="fa-solid fa-link"></i>
                    </button>

                    <button
                        type="button"
                        onclick="document.getElementById('gambar-isi').click()"
                        title="Masukkan gambar"
                    >
                        <i class="fa-regular fa-image"></i>
                    </button>

                    <input type="file" id="gambar-isi" accept="image/*" hidden>

                </div>

                <div
                    id="editor"
                    contenteditable="true"
                    spellcheck="true"
                >{!! old('isi', $karya->isi) !!}</div>

                <input type="hidden" name="isi" id="isi">

                <span class="hint">
                    Kamu bisa mengatur format tulisan menggunakan toolbar yang tersedia.
                </span>

                @error('isi')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <!-- TOMBOL -->

            <div class="bottom-actions">

                <a href="{{ route('karya.saya') }}" class="bottom-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    Batal
                </a>

                <button type="submit" class="bottom-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</main>

<script>
    const editor = document.getElementById('editor');
    const form = document.getElementById('formEditKarya');

    // Format tulisan
    function formatText(command, value = null) {
        editor.focus();
        document.execCommand(command, false, value);
    }

    // Format paragraf
    function formatBlock(tag) {
        if (!tag) return;

        editor.focus();
        document.execCommand('formatBlock', false, tag);
    }

    // Tambah tautan
    function insertLink() {
        const url = prompt('Masukkan alamat tautan:');

        if (url) {
            editor.focus();
            document.execCommand('createLink', false, url);
        }
    }

    // Preview gambar sampul
    document.getElementById('gambar').addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            this.value = '';
            return;
        }

        const preview = document.getElementById('preview-gambar');
        const container = document.getElementById('preview-container');

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
        container.style.display = 'block';
    });

    // Memasukkan gambar ke dalam isi karya
    document.getElementById('gambar-isi').addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            editor.focus();
            document.execCommand('insertImage', false, event.target.result);
        };

        reader.readAsDataURL(file);
        this.value = '';
    });

    // Simpan isi editor sebelum form dikirim
    form.addEventListener('submit', function () {
        document.getElementById('isi').value = editor.innerHTML.trim();
    });
</script>

</body>
</html>