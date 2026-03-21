<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Observacion;
use Illuminate\Http\Request;
use App\Http\Requests\StoreObservacionRequest;

class ObservacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(StoreObservacionRequest $request, Alumno $alumno)
    {
        // Agregar el user_id automáticamente
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        
        $alumno->observaciones()->create($data);

        return redirect()->back()->with('success', );
    }

    public function destroy(Observacion $observacion)
    {
        // Verificar que solo el creador o admin pueda eliminar
        if (auth()->id() != $observacion->user_id && auth()->user()->rol_id != 3) {
            abort(403, 'No tienes permiso para eliminar esta observación');
        }
        
        $observacion->delete();
        return redirect()->back()->with('success', );
    }
}