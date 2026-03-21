<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tmms24Test extends Model
{
    protected $table = 'tmms24_tests';
    protected $fillable = ['alumno_id','test_asignado_id','started_at','finished_at'];

    public function alumno() {
        return $this->belongsTo(\App\Models\Alumno::class, 'alumno_id');
    }
    public function asignacion()
    {
        return $this->belongsTo(
            AlumnoTestAsignacion::class,
            'test_asignado_id'
        );
    }
    protected $casts = [
    'started_at' => 'datetime',
    'finished_at' => 'datetime',
];
}