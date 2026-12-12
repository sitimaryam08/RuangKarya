<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genre extends Model
{
    protected $table = 'genre';

    protected $primaryKey = 'id_genre';

    public $timestamps = false;

    protected $fillable = [
        'id_genre',
        'nama_genre',
        'id_kategori'
    ];

    public function karyas(): HasMany
    {
        return $this->hasMany(
            Karya::class,
            'id_genre',
            'id_genre'
        );
    }
}