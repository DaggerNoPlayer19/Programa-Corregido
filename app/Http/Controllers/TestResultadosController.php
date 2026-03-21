<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AlumnoTestAsignacion;
use Illuminate\Http\Request;

class TestResultadosController extends Controller
{
    /**
     * Historial de resultados de un test asignado
     */
    public function index(Alumno $alumno, AlumnoTestAsignacion $test)
    {
        return view('psico.resultados.index', compact('alumno', 'test'));
    }

    /**
     * Resultado de un intento específico
     */
    public function show(Alumno $alumno, AlumnoTestAsignacion $test, $intentoId)
    {
        switch ($test->test_numero) {
            case 'test_bigfive':
                return redirect()->route(
                    'psico.bigfive.resultado',
                    [$alumno->id, $intentoId]
                );

            case 'test_tmms24':
                return redirect()->route(
                    'psico.tmms24.resultado',
                    [$alumno->id, $intentoId]
                );

            case 'test_terman':
                return redirect()->route(
                    'psico.terman.resultado',
                    [$alumno->id, $intentoId]
                );

            default:
                abort(404, 'Test no implementado');
        }
    }
}
