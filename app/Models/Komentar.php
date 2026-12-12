<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $table = 'komentar';

    protected $primaryKey = 'id_komentar';

    public $timestamps = false;

    protected $guarded = [];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function karya()
    {
        return $this->belongsTo(Karya::class, 'id_karya', 'id_karya');
    }
}