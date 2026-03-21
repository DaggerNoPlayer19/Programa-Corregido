<?php

namespace App\Traits;

use App\Models\Bitacora;

trait RegistraBitacora
{
    /**
     * Método PRINCIPAL - Registra cualquier acción
     */
    public function registrarBitacora($accion)
    {
        try {
            $usuario = auth()->user();
            
            Bitacora::create([
                'usuario_id' => $usuario->id,
                'usuario_nombre' => $usuario->name,
                'accion' => $accion,
                'created_at' => now()
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Error bitácora: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * MÉTODOS ESPECÍFICOS - Más fáciles de usar
     */
    public function bitacoraCrear($tipo, $identificador, $nombre)
    {
        return $this->registrarBitacora("CREÓ {$tipo}: {$identificador} - {$nombre}");
    }
    
    public function bitacoraEditar($tipo, $identificador, $nombre)
    {
        return $this->registrarBitacora("EDITÓ {$tipo}: {$identificador} - {$nombre}");
    }
    
    public function bitacoraBaja($tipo, $identificador, $nombre)
    {
        return $this->registrarBitacora("DIO DE BAJA {$tipo}: {$identificador} - {$nombre}");
    }
    
    public function bitacoraReactivar($tipo, $identificador, $nombre)
    {
        return $this->registrarBitacora("REACTIVÓ {$tipo}: {$identificador} - {$nombre}");
    }
    
    public function bitacoraEliminar($tipo, $identificador, $nombre)
    {
        return $this->registrarBitacora("ELIMINÓ {$tipo}: {$identificador} - {$nombre}");
    }
    
    public function bitacoraRestaurar($tipo, $identificador, $nombre)
    {
        return $this->registrarBitacora("RESTAURÓ {$tipo}: {$identificador} - {$nombre}");
    }
    
    public function bitacoraImportacion($tipo, $cantidad)
    {
        return $this->registrarBitacora("IMPORTÓ {$cantidad} {$tipo}");
    }
}