<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BigFiveTest extends Model
{
    protected $table = 'bigfive_tests'; // 👈 AJUSTA AL NOMBRE REAL

    protected $fillable = [
        'alumno_id',
        'started_at',
        'finished_at',
        'tiempo_total_minutos'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function respuestas()
    {
        return $this->hasMany(BigFiveRespuesta::class, 'test_id');
    }
}
