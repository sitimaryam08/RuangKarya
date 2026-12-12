<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Karya extends Model
{
    protected $table = 'karya';

    protected $primaryKey = 'id_karya';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
    'id_karya',
    'id_pengguna',
    'id_kategori',
    'judul',
    'deskripsi',
    'file_karya',
    'isi',
    'tanggal_upload',
    'nama_pencipta',
    'hak_cipta',
    'id_genre',
    'status',
    ];


    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function likes(): HasMany
{
    return $this->hasMany(Like::class, 'id_karya', 'id_karya');
}

public function komentars(): HasMany
{
    return $this->hasMany(Komentar::class, 'id_karya', 'id_karya');
}

public function favorits(): HasMany
{
    return $this->hasMany(Favorit::class, 'id_karya', 'id_karya');
}

public function genre(): BelongsTo
{
    return $this->belongsTo(
        Genre::class,
        'id_genre',
        'id_genre'
    );
}
}
