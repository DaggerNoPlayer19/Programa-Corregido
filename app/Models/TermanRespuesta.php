<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermanRespuesta extends Model
{
    protected $table = 'terman_respuestas';
    protected $fillable = [
        'alumno_id',
        'test_id',
        'pregunta_id',
        'respuesta'
    ];

    public function pregunta() {
        return $this->belongsTo(TermanPregunta::class, 'pregunta_id');
    }

    public function test() {
        return $this->belongsTo(TermanTest::class, 'test_id');
    }
}