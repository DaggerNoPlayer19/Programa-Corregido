<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tmms24Respuesta extends Model
{
    protected $table = 'tmms24_respuestas';
    protected $fillable = ['alumno_id','test_asignado_id','pregunta_numero','respuesta'];

    public function alumno() {
        return $this->belongsTo(\App\Models\Alumno::class, 'alumno_id');
    }

    public function pregunta() {
        return $this->hasOne(Tmms24Pregunta::class, 'numero', 'pregunta_numero');
    }
}
