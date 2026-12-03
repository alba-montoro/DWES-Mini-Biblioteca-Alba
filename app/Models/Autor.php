<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    protected $table = 'autor';

    protected $fillable = [
        'nombre',
        'apellidos',
        'nacionalidad',
        'fecha_nacimiento',
    ];

    public function libro(): HasMany
    {
        return $this->hasMany(Libro::class);
    }
}
