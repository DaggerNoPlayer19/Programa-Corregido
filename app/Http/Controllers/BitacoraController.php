<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BitacoraController extends Controller
{
    public function exportarPDF(Request $request)
    {
        // Consulta base
        $query = Bitacora::orderBy('created_at', 'desc');
        
        // Filtrar por fechas si vienen
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('created_at', [
                $request->fecha_inicio . ' 00:00:00',
                $request->fecha_fin . ' 23:59:59'
            ]);
        }
        
        // Obtener registros
        $bitacoras = $query->get();
        
        // Generar PDF
        $pdf = Pdf::loadView('pdf.bitacora', [
            'bitacoras' => $bitacoras,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'fecha_generacion' => now()->format('d/m/Y H:i:s')
        ]);
        
        // Descargar PDF
        return $pdf->download('bitacora_' . now()->format('Ymd_His') . '.pdf');
    }
}