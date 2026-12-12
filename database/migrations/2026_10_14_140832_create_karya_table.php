<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karya extends Model
{
    protected $table = 'karya';

    protected $primaryKey = 'id_karya';

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'judul',
        'deskripsi',
        'file_karya',
        'tanggal_upload',
        'nama_pencipta',
        'hak_cipta',
        'status',
        'isi',
        'genre',
    ];

    public $timestamps = false;
}
