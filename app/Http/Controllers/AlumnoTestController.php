<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AlumnoTestAsignacion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AlumnoTestController extends Controller
{
    public function store(Request $request, $alumnoId)
    {
        // Validar entrada
        $request->validate([
            'test_numero' => 'required|string'
        ]);

        // Validar que el alumno exista
        $alumno = Alumno::findOrFail($alumnoId);

        // Prevenir duplicados
        $existe = AlumnoTestAsignacion::where('alumno_id', $alumnoId)
            ->where('test_numero', $request->test_numero)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Este test ya está asignado al alumno.');
        }

        // Registrar asignación con estado inicial
        AlumnoTestAsignacion::create([
            'alumno_id' => $alumnoId,
            'test_numero' => $request->test_numero,
            'fecha_asignacion' => Carbon::now(),
            'estado' => 'pendiente',
            'puede_reintentar' => true,
            'completado' => false,
            'intentos' => 0
        ]);

        return back()->with('success', 'Test asignado correctamente.');
    }

    public function destroy($alumnoId, $id)
    {
        $asignacion = AlumnoTestAsignacion::where('alumno_id', $alumnoId)
            ->where('id', $id)
            ->firstOrFail();

        $asignacion->delete();

        return back()->with('success', 'Test eliminado correctamente.');
    }

    public function iniciarTest($alumnoId, $testNumero)
    {
        // Verificar que el test esté asignado a ESE alumno
        $testAsignado = AlumnoTestAsignacion::where('alumno_id', $alumnoId)
            ->where('test_numero', $testNumero)
            ->firstOrFail();

        // 🔒 Verificar si puede iniciar el test
        if (!$testAsignado->estaHabilitado()) {
            return redirect()->route('alumno.tests')
                ->with('error', 'Este test no está habilitado para contestar. Contacta al administrador.');
        }

        // Registrar el intento
        $testAsignado->registrarIntento();

        // Redirigir al test según el tipo
        switch ($testNumero) {
            case 'test_tmms24':
                return redirect()->route(
                    'tmms24.instrucciones',
                    [$alumnoId, $testAsignado->id]
                );

            case 'test_terman':
                return redirect()->route(
                    'terman.instrucciones',
                    [$alumnoId, $testAsignado->id]
                );

            case 'test_bigfive':
                return redirect()->route(
                    'bigfive.instrucciones',
                    [$alumnoId, $testAsignado->id]
                );

            case 'test_4':
                return redirect()->route(
                    'test4.instrucciones',
                    [$alumnoId, $testAsignado->id]
                );

            default:
                abort(404, 'Test no implementado');
        }
    }

    // 🔹 NUEVOS MÉTODOS PARA ADMIN
    public function reactivar($alumnoId, $testId)
    {
        $asignacion = AlumnoTestAsignacion::where('alumno_id', $alumnoId)
            ->where('id', $testId)
            ->firstOrFail();

        $asignacion->reactivar();

        return back()->with('success', 'Test reactivado exitosamente. El alumno podrá contestarlo nuevamente.');
    }

    public function deshabilitar($alumnoId, $testId)
    {
        $asignacion = AlumnoTestAsignacion::where('alumno_id', $alumnoId)
            ->where('id', $testId)
            ->firstOrFail();

        $asignacion->deshabilitar();

        return back()->with('success', 'Test deshabilitado exitosamente.');
    }

    public function habilitar($alumnoId, $testId)
    {
        $asignacion = AlumnoTestAsignacion::where('alumno_id', $alumnoId)
            ->where('id', $testId)
            ->firstOrFail();

        $asignacion->habilitar();

        return back()->with('success', 'Test habilitado exitosamente.');
    }
}