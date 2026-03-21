<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Observacion extends Model
{
    use HasFactory;

    // AGREGA ESTA LÍNEA
    protected $table = 'observaciones';

    protected $fillable = [
        'contenido',
        'alumno_id',
        'user_id'
    ];

    // Relación con el alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    // Relación con el usuario (psicólogo/psicopedagogo)
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scope para filtrar por usuario actual
    public function scopeDelUsuarioActual($query)
    {
        return $query->where('user_id', auth()->id());
    }
}