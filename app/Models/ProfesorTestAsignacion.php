<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfesorTestAsignacion extends Model
{
    use HasFactory;

    protected $table = 'profesor_test_asignacion';

    protected $fillable = [
        'profesor_id',
        'test_numero',
        'fecha_asignacion',
        'estado',
        'intentos',
        'ultimo_intento',
        'puede_reintentar',
        'completado'
    ];

    protected $casts = [
        'puede_reintentar' => 'boolean',
        'completado' => 'boolean',
        'fecha_asignacion' => 'datetime',
        'ultimo_intento' => 'datetime'
    ];

    // Relación con profesor
    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    // 🔹 MÉTODOS DE ESTADO
    public function estaPendiente()
    {
        return $this->estado === 'pendiente';
    }

    public function estaCompletado()
    {
        return $this->estado === 'completado' || $this->completado === true;
    }

    public function estaBloqueado()
    {
        return $this->estado === 'bloqueado';
    }

    public function estaHabilitado()
    {
        // Está habilitado si está pendiente O si está completado pero puede reintentar
        return $this->estaPendiente() || ($this->estaCompletado() && $this->puede_reintentar);
    }

    // 🔹 MÉTODOS DE ACCIÓN
    public function marcarComoCompletado()
{
    \Log::info('Marcando como completado - ID: ' . $this->id);
    
    $this->update([
        'estado' => 'completado',
        'completado' => true,
        'puede_reintentar' => false
    ]);
    
    \Log::info('Actualizado - Estado: completado, Completado: true, Puede_reintentar: false');
    
    return $this;
}

    public function reactivar()
    {
        $this->update([
            'estado' => 'pendiente',
            'puede_reintentar' => true
        ]);
    }

    public function deshabilitar()
    {
        $this->update([
            'estado' => 'bloqueado',
            'puede_reintentar' => false
        ]);
    }

    public function registrarIntento()
    {
        $this->increment('intentos');
        $this->update([
            'ultimo_intento' => now(),
            'estado' => 'pendiente' // Al iniciar un intento, pasa a pendiente
        ]);
    }
    
public function habilitar()
{
    $this->update([
        'estado' => 'pendiente',
        'puede_reintentar' => true
    ]);
    
    return $this;
}
}