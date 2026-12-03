<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class libro extends Model
{
    protected $table = 'autor';

    protected $fillable = [
        'autor_id',
        'titulo',
        'isbn',
        'anio_publicacion',
        'paginas',
        'sinopsis'
    ];

    public function autor(): BelongsTo {
    return $this->belongsTo(autor::class);
    }
}
