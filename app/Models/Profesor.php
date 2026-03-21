<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profesor extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'profesores';
    
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'correo',
        'numero_empleado',
        'estado',
        'fecha_nacimiento',
        'descripcion',
        'user_id'
    ];

    protected $dates = [
        'fecha_nacimiento',
        'deleted_at',
    ];

    public function tests()
    {
        return $this->hasMany(\App\Models\ProfesorTestAsignacion::class, 'profesor_id');
    }
     public function testAsignaciones()
    {
        return $this->hasMany(ProfesorTestAsignacion::class, 'profesor_id');
    }

    // Relación con todas las observaciones
    public function observaciones()
    {
        return $this->hasMany(ObservacionesProfesores::class, 'profesor_id');
    }

    // Relación con observaciones filtradas por usuario actual
    public function observacionesVisibles($orden = 'recientes')
    {
        $user = auth()->user();
        
        if (!$user) {
            return $this->observaciones()->whereRaw('1=0'); // Retorna vacío
        }
        
        $query = $this->observaciones()->with('usuario');
        
        // Si no es admin, solo ver las propias
        if ($user->rol_id != 3) { // No es ADMINISTRADOR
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

    // Calcular edad
    public function getEdadAttribute()
    {
        return $this->fecha_nacimiento ? 
               now()->diffInYears($this->fecha_nacimiento) : 
               null;
    }
    public function show(Profesor $profesor, Request $request)
{       
    // Cargar la relación tests con orden descendente
    $profesor->load(['tests' => function($query) {
        $query->orderBy('fecha_asignacion', 'desc');
    }]);
    
    $orden = $request->get('orden', 'recientes');
    
    return view('psicoprofe.show', [
        'profesor' => $profesor,
        'orden' => $orden
    ]);
}

}