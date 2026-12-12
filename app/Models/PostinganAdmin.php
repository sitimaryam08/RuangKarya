<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin;

class PostinganAdmin extends Model
{
    protected $table = 'postingan_admin';

    protected $primaryKey = 'id_postingan';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'isi_postingan',
        'foto_postingan',
        'tanggal_posting',
    ];

    protected $casts = [
        'tanggal_posting' => 'datetime',
    ];

    // Relasi ke tabel admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
