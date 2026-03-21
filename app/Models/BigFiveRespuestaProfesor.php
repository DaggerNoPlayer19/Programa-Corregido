<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BigFiveRespuestaProfesor extends Model
{
    use HasFactory;

    protected $table = 'bigfive_respuestas_profesor';

    protected $fillable = [
        'profesor_id',
        'test_id',
        'pregunta_id',
        'respuesta'
    ];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }

    public function test()
    {
        return $this->belongsTo(BigFiveTestProfesor::class, 'test_id');
    }

    public function pregunta()
    {
        return $this->belongsTo(BigFivePregunta::class, 'pregunta_id');
    }
}