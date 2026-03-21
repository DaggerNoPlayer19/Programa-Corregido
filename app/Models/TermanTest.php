<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermanTest extends Model
{
    protected $table = 'terman_tests';

    protected $fillable = [
        'nombre',
        'descripcion',
        'alumno_id',
        'started_at',
        'finished_at',
        'tiempo_total_minutos'
    ];
     protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function alumno()
    {
        return $this->belongsTo(\App\Models\Alumno::class);
    }
}