<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObservacionesProfesores extends Model
{
    use HasFactory;
    
    protected $table = 'observaciones_profesores';

    protected $fillable = [
        'profesor_id', 
        'contenido',
        'user_id' // Agregar este campo
    ];

    // Relación con el profesor
    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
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