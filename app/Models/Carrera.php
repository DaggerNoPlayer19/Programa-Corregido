<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $table = 'carreras';
    protected $primaryKey = 'idcarrera';

    protected $fillable = [
        'descripcion',
    ];

    // 🔹 Relación inversa: una carrera tiene muchos alumnos
    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'carrera_id', 'idcarrera');
    }
}
