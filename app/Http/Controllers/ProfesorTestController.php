<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use App\Models\ProfesorTestAsignacion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProfesorTestController extends Controller
{
    public function store(Request $request, $profesorId)
    {
        // Validar entrada
        $request->validate([
            'test_numero' => 'required|string'
        ]);

        // Validar que el profesor exista
        $profesor = Profesor::findOrFail($profesorId);

        // Prevenir duplicados
        $existe = ProfesorTestAsignacion::where('profesor_id', $profesorId)
            ->where('test_numero', $request->test_numero)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Este test ya está asignado al profesor.');
        }

        // Registrar asignación con estado inicial
        ProfesorTestAsignacion::create([
            'profesor_id' => $profesorId,
            'test_numero' => $request->test_numero,
            'fecha_asignacion' => Carbon::now(),
            'estado' => 'pendiente',
            'puede_reintentar' => true,
            'completado' => false,
            'intentos' => 0
        ]);

        return back()->with('success', 'Test asignado correctamente.');
    }

    public function destroy($profesorId, $id)
    {
        $asignacion = ProfesorTestAsignacion::where('profesor_id', $profesorId)
            ->where('id', $id)
            ->firstOrFail();

        $asignacion->delete();

        return back()->with('success', 'Test eliminado correctamente.');
    }

    public function iniciarTest($profesorId, $testNumero)
    {
        // Verificar que el test esté asignado a ESE profesor
        $testAsignado = ProfesorTestAsignacion::where('profesor_id', $profesorId)
            ->where('test_numero', $testNumero)
            ->firstOrFail();

        // 🔒 Verificar si puede iniciar el test
        if (!$testAsignado->estaHabilitado()) {
            return redirect()->route('profesor.tests')
                ->with('error', 'Este test no está habilitado para contestar. Contacta al administrador.');
        }

        // Registrar el intento
        $testAsignado->registrarIntento();

        // Redirigir al test según el tipo
        switch ($testNumero) {
            case 'test_tmms24':
                return redirect()->route(
                    'tmms24.instrucciones.profesor',
                    [$profesorId, $testAsignado->id]
                );

            case 'test_terman':
                return redirect()->route(
                    'terman.instrucciones.profesor',
                    [$profesorId, $testAsignado->id]
                );

            case 'test_bigfive':
                return redirect()->route(
                    'bigfive.instrucciones.profesor',
                    [$profesorId, $testAsignado->id]
                );

            default:
                abort(404, 'Test no implementado');
        }
    }

    // 🔹 NUEVO MÉTODO: Reactivar test desde admin
    // En ProfesorTestController
public function reactivar($profesorId, $testId)
{
    $asignacion = ProfesorTestAsignacion::where('profesor_id', $profesorId)
        ->where('id', $testId)
        ->firstOrFail();

    $asignacion->reactivar();

    return back()->with('success', 'Test reactivado exitosamente. El profesor podrá contestarlo nuevamente.');
}

public function deshabilitar($profesorId, $testId)
{
    $asignacion = ProfesorTestAsignacion::where('profesor_id', $profesorId)
        ->where('id', $testId)
        ->firstOrFail();

    $asignacion->deshabilitar();

    return back()->with('success', 'Test deshabilitado exitosamente.');
}
// Agrega este método junto a reactivar() y deshabilitar()
public function habilitar($profesorId, $testId)
{
    $asignacion = ProfesorTestAsignacion::where('profesor_id', $profesorId)
        ->where('id', $testId)
        ->firstOrFail();

    $asignacion->update([
        'estado' => 'pendiente',
        'puede_reintentar' => true
    ]);

    return back()->with('success', 'Test habilitado exitosamente. El profesor podrá contestarlo.');
}
}