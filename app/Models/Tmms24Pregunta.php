<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tmms24Pregunta extends Model
{
    protected $table = 'tmms24_preguntas';

    protected $fillable = [
        'numero',
        'texto'
    ];

    public function getTextoPreguntaAttribute()
    {
        return $this->texto;
    }
}