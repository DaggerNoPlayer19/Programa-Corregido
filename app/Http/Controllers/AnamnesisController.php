<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Anamnesis;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AnamnesisController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Mostrar historial de anamnesis de un alumno CON FILTROS
// En el método index del AnamnesisController
public function index($alumno_id, Request $request)
{
    $alumno = Alumno::findOrFail($alumno_id);
    
    // Obtener el parámetro de orden (si existe)
    $orden = $request->get('orden', 'recientes');
    
    // Aplicar ordenación según el filtro
    $query = $alumno->anamnesis();
    
    if ($orden == 'antiguas') {
        $query->orderBy('fecha_cuestionario', 'asc'); // Más antiguas primero
    } else {
        $query->orderBy('fecha_cuestionario', 'desc'); // Más recientes primero (por defecto)
    }
    
    $anamnesis = $query->get();
    
    // Debug: Verifica qué está pasando
    // dd($orden, $anamnesis->pluck('fecha_cuestionario'));
    
    return view('anamnesis.index', [
        'alumno' => $alumno,
        'anamnesis' => $anamnesis,
        'orden' => $orden
    ]);
}

    // El resto de los métodos se mantienen igual...
    public function create($alumno_id)
    {
        $alumno = Alumno::findOrFail($alumno_id);
        
        $edad = $alumno->fecha_nacimiento ? 
                $alumno->fecha_nacimiento->age : 
                null;
        
        return view('anamnesis.create', compact('alumno', 'edad'));
    }

    public function store(Request $request, $alumno_id)
    {
        $request->validate([
            'fecha_cuestionario' => 'required|date',
            'curso_actual' => 'nullable|string|max:100',
        ]);

        $anamnesis = new Anamnesis($request->all());
        $anamnesis->alumno_id = $alumno_id;
        $anamnesis->save();

        return redirect()->route('psico.show', $alumno_id)
            ->with('success', );
    }

    public function show($id)
    {
        $anamnesis = Anamnesis::with('alumno')->findOrFail($id);
        $alumno = $anamnesis->alumno;
        
        $edad = $alumno->fecha_nacimiento ? 
                $alumno->fecha_nacimiento->diff($anamnesis->fecha_cuestionario)->y : 
                null;
        
        return view('anamnesis.show', compact('anamnesis', 'alumno', 'edad'));
    }

    public function edit($id)
    {
        $anamnesis = Anamnesis::with('alumno')->findOrFail($id);
        $alumno = $anamnesis->alumno;
        
        $edad = $alumno->fecha_nacimiento ? 
                $alumno->fecha_nacimiento->diff($anamnesis->fecha_cuestionario)->y : 
                null;
        
        return view('anamnesis.edit', compact('anamnesis', 'alumno', 'edad'));
    }

    public function update(Request $request, $id)
    {
        $anamnesis = Anamnesis::findOrFail($id);
        
        $request->validate([
            'fecha_cuestionario' => 'required|date',
            'curso_actual' => 'nullable|string|max:100',
        ]);

        $anamnesis->update($request->all());

        return redirect()->route('anamnesis.show', $id)
            ->with('success', 'Cuestionario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $anamnesis = Anamnesis::findOrFail($id);
        $alumno_id = $anamnesis->alumno_id;
        $anamnesis->delete();

        return redirect()->route('anamnesis.index', $alumno_id)
            ->with('success', 'Cuestionario eliminado correctamente.');
    }
    
    public function exportarPdf($id)
    {
        $anamnesis = Anamnesis::with('alumno')->findOrFail($id);
        $alumno = $anamnesis->alumno;
        
        $edad = $alumno->fecha_nacimiento ? 
                $alumno->fecha_nacimiento->diff($anamnesis->fecha_cuestionario)->y : 
                null;
        
        $fileName = 'anamnesis_' . str_replace(' ', '_', $alumno->nombre . '_' . $alumno->apellido_paterno) . '_' . $anamnesis->fecha_cuestionario->format('Ymd') . '.pdf';
        
        $pdf = Pdf::loadView('anamnesis.pdf', [
            'anamnesis' => $anamnesis,
            'alumno' => $alumno,
            'edad' => $edad,
        ]);
        
        $pdf->setPaper('letter', 'portrait');
        
        if (request()->input('action') === 'download') {
            return $pdf->download($fileName);
        }
        
        return $pdf->stream($fileName);
    }
}