<?php

namespace App\Http\Controllers;

use App\Models\TermanPregunta;
use App\Models\BigFivePregunta;
use App\Models\Tmms24Pregunta;
use Illuminate\Http\Request;
use App\Models\Alumno;

class TestController extends Controller
{
    public function index()
    {
        $tests = [
            'Test Big Five' => BigFivePregunta::all(),

            'Test Terman-Merril' => TermanPregunta::orderBy('serie')
                                                   ->orderBy('id')
                                                   ->get(),

            'Test TMMS-24' => Tmms24Pregunta::orderBy('numero')->get(),
        ];

        return view('tests.index', compact('tests'));
    }
    public function verInforme(Alumno $alumno, TermanTest $intento)
    {
        if ($intento->alumno_id !== $alumno->id) {
            abort(403);
        }

        return view(
            'psico.resultados.terman',
            compact('alumno', 'intento')
        );
    }
}
