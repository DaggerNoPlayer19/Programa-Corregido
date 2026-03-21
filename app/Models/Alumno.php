<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alumno extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'correo',
        'matricula',
        'estado',
        'fecha_nacimiento',
        'descripcion',
        'carrera_id',
    ];

    protected $dates = [
        'fecha_nacimiento',
        'deleted_at',
    ];

    // 🔹 Relación con carrera
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'carrera_id', 'idcarrera');
    }

    public function tests()
    {
        return $this->hasMany(\App\Models\AlumnoTestAsignacion::class, 'alumno_id');
    }

    // Relación con todas las observaciones
    public function observaciones()
    {
        return $this->hasMany(Observacion::class, 'alumno_id');
    }

    // Relación con observaciones filtradas por usuario actual
    // AHORA ACEPTA PARÁMETRO DE ORDENACIÓN
    public function observacionesVisibles($orden = 'recientes')
    {
        $user = auth()->user();
        
        if (!$user) {
            return $this->observaciones()->whereRaw('1=0'); // Retorna vacío
        }
        
        $query = $this->observaciones()->with('usuario');
        
        // Si no es admin, solo ver las propias
        if ($user->rol_id != 3) {
            $query->where('user_id', $user->id);
        }
        
        // Aplicar ordenación según el parámetro
        switch($orden) {
            case 'antiguas':
                $query->orderBy('created_at', 'asc'); // Más antiguas primero
                break;
                
            case 'usuario':
                $query->orderBy('user_id', 'asc')
                      ->orderBy('created_at', 'desc'); // Ordenar por usuario
                break;
                
            case 'recientes':
            default:
                $query->orderBy('created_at', 'desc'); // Más recientes primero
                break;
        }
        
        return $query;
    }

    public function testsAsignados()
    {
        return $this->hasMany(\App\Models\AlumnoTestAsignacion::class, 'alumno_id');
    }

    // NUEVA RELACIÓN CON ANAMNESIS
    public function anamnesis()
    {
        return $this->hasMany(Anamnesis::class, 'alumno_id');
    }

    // Relación con user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Calcular edad
    public function getEdadAttribute()
    {
        return $this->fecha_nacimiento ? 
               $this->fecha_nacimiento->age : 
               null;
    }
}