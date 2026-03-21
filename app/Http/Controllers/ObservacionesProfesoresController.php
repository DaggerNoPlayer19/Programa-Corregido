<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profesor;
use App\Models\ObservacionesProfesores;
use App\Http\Requests\StoreObservacionProfesorRequest;

class ObservacionesProfesoresController extends Controller
{
    /**
     * Guardar una nueva observación para un profesor
     */
    public function store(StoreObservacionProfesorRequest $request, Profesor $profesor)
    {
        // Agregar el user_id automáticamente
        $data = $request->validated();
        $data['profesor_id'] = $profesor->id;
        $data['user_id'] = auth()->id();

        ObservacionesProfesores::create($data);

        return redirect()->back()->with('success', );
    }

    /**
     * Eliminar una observación
     */
    public function destroy(ObservacionesProfesores $observacion)
    {
        // Verificar que solo el creador o admin pueda eliminar
        if (auth()->id() != $observacion->user_id && auth()->user()->rol_id != 3) {
            abort(403, 'No tienes permiso para eliminar esta observación');
        }
        
        $observacion->delete();

        return redirect()->back()->with('success', );
    }
}