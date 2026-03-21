<?php

namespace App\Http\Controllers;

use App\Models\BigFiveTest;
use App\Models\BigFivePregunta;
use App\Models\BigFiveRespuesta;
use Illuminate\Http\Request;

class BigFiveAdminController extends Controller
{
    /**
     * Lista todos los tests realizados
     */
    public function index()
    {
        $tests = BigFiveTest::with('alumno')->latest()->get();
        return view('bigfive.admin.index', compact('tests'));
    }

    /**
     * Ver detalle completo de un test
     */
    public function ver($test_id)
    {
        $test = BigFiveTest::with('alumno')->findOrFail($test_id);
        $preguntas = BigFivePregunta::all();

        $respuestas = BigFiveRespuesta::where('test_id', $test_id)
            ->pluck('respuesta', 'pregunta_id');

        return view('bigfive.admin.ver', compact('test', 'preguntas', 'respuestas'));
    }

    /**
     * Eliminar test
     */
    public function eliminar($test_id)
    {
        BigFiveTest::findOrFail($test_id)->delete();
        return redirect()->route('bigfive.admin')->with('ok', 'Test eliminado');
    }
}
