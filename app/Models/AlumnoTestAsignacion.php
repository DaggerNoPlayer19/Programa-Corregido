<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumnoTestAsignacion extends Model
{
    use HasFactory;

    protected $table = 'alumno_test_asignacion';

    protected $fillable = [
        'alumno_id',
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

    // Relación con alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    // 🔹 MÉTODOS DE ESTADO (igual que para profesores)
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
        return $this->estaPendiente() || ($this->estaCompletado() && $this->puede_reintentar);
    }

    // 🔹 MÉTODOS DE ACCIÓN
    public function marcarComoCompletado()
    {
        $this->update([
            'estado' => 'completado',
            'completado' => true,
            'puede_reintentar' => false
        ]);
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

    public function habilitar()
    {
        $this->update([
            'estado' => 'pendiente',
            'puede_reintentar' => true
        ]);
    }

    public function registrarIntento()
    {
        $this->increment('intentos');
        $this->update([
            'ultimo_intento' => now(),
            'estado' => 'pendiente'
        ]);
    }
}