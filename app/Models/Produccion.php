<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produccion extends Model
{
    protected $fillable = [
        'titulo',
        'artista',
        'genero',
        'fecha_lanzamiento',
        'estudio',
        'costo',
    ];
}
