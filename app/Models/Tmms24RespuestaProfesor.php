<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tmms24RespuestaProfesor extends Model
{
    protected $table = 'tmms24_respuestas_profesor';
    
    protected $fillable = [
        'profesor_id',
        'test_asignado_id',
        'pregunta_numero',
        'respuesta'
    ];
    
    public function pregunta()
    {
        return $this->belongsTo(Tmms24Pregunta::class, 'pregunta_numero', 'numero');
    }
}