<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermanTestProfesor extends Model
{
    use HasFactory;

    protected $table = 'terman_test_profesor';

    protected $fillable = [
        'profesor_id',
        'test_asignado_id',
        'nombre',
        'descripcion',
        'started_at',
        'finished_at',
        'tiempo_total_minutos'
    ];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }

    public function respuestas()
    {
        return $this->hasMany(TermanRespuestaProfesor::class, 'test_id');
    }
}