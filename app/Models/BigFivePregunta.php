<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BigFivePregunta extends Model
{
    use HasFactory;

    // 🔥 Nombre correcto de la tabla
    protected $table = 'bigfive_preguntas';

    protected $fillable = ['enunciado'];

    // Accessor unificado para tu blade
    public function getTextoPreguntaAttribute()
    {
        return $this->enunciado;
    }
}
