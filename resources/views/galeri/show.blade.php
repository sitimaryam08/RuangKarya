
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $karya->judul }} - Ruang Karya</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #ffffff;
            color: #30252b;
        }

        /* NAVBAR */
        nav {
            padding: 18px 6%;
            background: #ffffff;
            border-bottom: 1px solid #f1e5e8;
        }

        nav a {
            color: #8e1c1c;
            text-decoration: none;
            font-weight: 700;
            transition: 0.2s;
        }

        nav a:hover {
            color: #893a3a;
        }

        /* CONTAINER */
        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 0 16px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #f1e5e8;
            border-radius: 16px;
            overflow: hidden;
        }

        /* COVER */
        .cover {
            width: 100%;
            max-height: 480px;
            object-fit: cover;
            display: block;
        }

        .content {
            padding: 25px;
        }

        /* IDENTITAS KARYA */
        .author {
            color: #893a3a;
            font-size: 14px;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 28px;
            margin: 10px 0;
            color: #30252b;
            font-weight: 700;
        }

        .description {
            color: #893a3a;
            line-height: 1.8;
        }

        /* ISI CERPEN */
        .story {
            font-size: 16px;
            line-height: 1.9;
            color: #30252b;
            overflow-wrap: anywhere;
        }

        /* ISI PUISI */
        .story-poem {
            font-size: 19px;
            line-height: 2.1;
            color: #30252b;
            white-space: pre-wrap;
            overflow-wrap: break-word;
            word-break: normal;
            text-align: left;
            margin-top: 25px;
            padding: 5px 0;
        }

        /* TOMBOL AKSI */
        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 24px 0;
        }

        .actions button,
        .delete-button {
            padding: 10px 15px;
            border: 1px solid #eadde3;
            border-radius: 9px;
            background: #ffffff;
            color: #8e1c1c;
            cursor: pointer;
            font: inherit;
            transition: 0.2s;
        }

        .actions button:hover,
        .delete-button:hover {
            background: #fff0f0;
            border-color: #8e1c1c;
        }

        .delete-button {
            color: #b42338;
        }

        /* KOMENTAR */
        .comment-box {
            display: flex;
            gap: 10px;
            margin: 15px 0 25px;
        }

        .comment-box input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #eadde3;
            border-radius: 9px;
            outline: none;
            font: inherit;
        }

        .comment-box input:focus {
            border-color: #8e1c1c;
        }

        .comment-box button {
            border: 0;
            border-radius: 9px;
            padding: 12px 16px;
            background: #8e1c1c;
            color: #ffffff;
            cursor: pointer;
            font: inherit;
            transition: 0.2s;
        }

        .comment-box button:hover {
            background: #893a3a;
        }

        .comment {
            padding: 14px 0;
            border-bottom: 1px solid #f1e5e8;
        }

        .comment strong {
            color: #8e1c1c;
        }

        .comment p {
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        /* PESAN */
        .message {
            padding: 12px;
            background: #fff0f0;
            color: #893a3a;
            border-radius: 8px;
        }

        /* RESPONSIVE */
        @media(max-width: 600px) {
            .container {
                margin: 20px auto;
            }

            .content {
                padding: 17px;
            }

            h1 {
                font-size: 23px;
            }

            .story {
                font-size: 15px;
            }

            .story-poem {
                font-size: 17px;
                line-height: 2;
            }

            .comment-box {
                flex-direction: column;
            }

            .comment-box button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}">
        <i class="fa-solid fa-arrow-left"></i> Ruang Karya
    </a>
</nav>

<main class="container">
    <article class="card">

        {{-- COVER KARYA --}}
        @if ($karya->file_karya && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->file_karya))
            <img class="cover"
                 src="{{ asset('storage/' . $karya->file_karya) }}"
                 alt="{{ $karya->judul }}">
        @endif

        <div class="content">

            {{-- PESAN BERHASIL --}}
            @if (session('success'))
                <p class="message">{{ session('success') }}</p>
            @endif

            {{-- INFORMASI PENULIS --}}
            <div class="author">
                <i class="fa-regular fa-user"></i>
                {{ $karya->pengguna->username ?? $karya->pengguna->nama ?? $karya->nama_pencipta }}
                · {{ $karya->kategori->nama_kategori ?? 'Karya' }}
            </div>

            {{-- JUDUL --}}
            <h1>{{ $karya->judul }}</h1>

            {{-- DESKRIPSI --}}
            @if ($karya->deskripsi)
                <p class="description">{{ $karya->deskripsi }}</p>
            @endif

            {{-- ISI KARYA --}}
            @if ($karya->isi)

                @if (strtolower(trim($karya->kategori->nama_kategori ?? '')) === 'puisi')

                    {{-- TAMPILAN KHUSUS PUISI --}}
                    <div class="story-poem">{{ $karya->isi }}</div>

                @else

                    {{-- TAMPILAN CERPEN --}}
                    <div class="story">{!! $karya->isi !!}</div>

                @endif

            @endif

            {{-- LIKE DAN FAVORIT --}}
            <div class="actions">

                <form action="{{ route('karya.like', $karya) }}" method="POST">
                    @csrf

                    <button type="submit">
                        <i class="fa-regular fa-heart"></i>
                        Like
                        ({{ DB::table('likes')->where('id_karya', $karya->id_karya)->count() }})
                    </button>
                </form>

                <form action="{{ route('karya.favorit', $karya) }}" method="POST">
                    @csrf

                    <button type="submit">
                        <i class="fa-regular fa-bookmark"></i>
                        Simpan
                    </button>
                </form>

            </div>

            {{-- HAPUS KARYA --}}
            @if (auth()->check() && auth()->user()->id_pengguna == $karya->id_pengguna)

                <form action="{{ route('karya.destroy', $karya) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus karya ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="delete-button" type="submit">
                        <i class="fa-regular fa-trash-can"></i>
                        Hapus karya
                    </button>

                </form>

            @endif

            <hr style="border:0;border-top:1px solid #f1e5e8;margin:25px 0">

            {{-- KOMENTAR --}}
            <h2>Komentar</h2>

            @auth
                <form class="comment-box"
                      action="{{ route('karya.komentar', $karya) }}"
                      method="POST">

                    @csrf

                    <input type="text"
                           name="isi_komentar"
                           placeholder="Tulis komentar..."
                           maxlength="2000"
                           required>

                    <button type="submit">Kirim</button>

                </form>
            @else
                <p>
                    <a href="{{ route('login') }}" style="color:#8e1c1c;">
                        Login
                    </a>
                    untuk memberi like dan komentar.
                </p>
            @endauth

            @error('isi_komentar')
                <p style="color:#b42338">{{ $message }}</p>
            @enderror

            {{-- MENGAMBIL KOMENTAR --}}
            @php
                $komentars = DB::table('komentar')
                    ->leftJoin('pengguna', 'komentar.id_pengguna', '=', 'pengguna.id_pengguna')
                    ->where('komentar.id_karya', $karya->id_karya)
                    ->select('komentar.*', 'pengguna.username', 'pengguna.nama')
                    ->orderByDesc('komentar.id_komentar')
                    ->get();
            @endphp

            {{-- DAFTAR KOMENTAR --}}
            @forelse ($komentars as $komentar)

                <div class="comment">
                    <strong>
                        {{ $komentar->username ?? $komentar->nama ?? 'Pengguna' }}
                    </strong>

                    <p>{{ $komentar->isi_komentar }}</p>
                </div>

            @empty

                <p class="description">
                    Belum ada komentar. Jadilah yang pertama!
                </p>

            @endforelse

        </div>
    </article>
</main>

</body>
</html>
