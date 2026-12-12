<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'nama',
        'username',
        'email',
        'password',
        'foto_profile',
        'bio',
        'tanggal_daftar',
    ];

    protected $hidden = [
        'password',
    ];

    public function karyas(): HasMany
    {
        return $this->hasMany(
            Karya::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}