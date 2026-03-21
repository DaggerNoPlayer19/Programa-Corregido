<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BigFiveRespuesta extends Model
{
    protected $table = 'bigfive_respuestas'; // 👈 nombre real de la tabla

    protected $fillable = [
        'test_id',
        'pregunta_id',
        'alumno_id',
        'respuesta'
    ];

    public function pregunta()
    {
        return $this->belongsTo(BigFivePregunta::class);
    }

    public function test()
    {
        return $this->belongsTo(BigFiveTest::class);
    }
}

