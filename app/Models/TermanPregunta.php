<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermanPregunta extends Model
{
    protected $table = 'terman_preguntas';

    protected $fillable = [
        'test_id',
        'serie',
        'tipo',
        'texto'
    ];

    // RELACIÓN CORRECTA
    public function opciones()
    {
        return $this->hasMany(TermanOpcion::class, 'pregunta_id');
    }

    // Accessor para blade
    public function getTextoPreguntaAttribute()
    {
        return $this->texto;
    }
}

