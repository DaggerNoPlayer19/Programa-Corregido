<?php

namespace App\Http\Controllers;

use App\Models\Tmms24Pregunta;
use App\Models\Tmms24Respuesta;
use App\Models\Tmms24Test;
use Illuminate\Http\Request;
use App\Models\Alumno;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\AlumnoTestAsignacion;

class Tmms24Controller extends Controller
{
    // Inicia el test en la pregunta 1
    public function iniciar($alumnoId, $testAsignadoId)
{
    $test = \App\Models\Tmms24Test::create([
        'alumno_id' => $alumnoId,
        'test_asignado_id' => $testAsignadoId,
        'started_at' => now(),
    ]);

    session([
        'tmms24_test_id' => $test->id,
        'tmms24_pregunta_actual' => 1
    ]);

    return redirect()->route('tmms24.pregunta', 1);
}

    // Muestra una pregunta según número
    public function mostrarPregunta($numero)
    {
        $pregunta = Tmms24Pregunta::where('numero', $numero)->firstOrFail();

        $alumnoId = session('tmms24_alumno');
        $testAsignadoId = session('tmms24_test_asignado');

        return view('tmms24.pregunta', compact('pregunta', 'alumnoId', 'testAsignadoId'));
    }

    // Guarda respuesta y avanza
    public function guardarRespuesta(Request $request)
{
    $testId = session('tmms24_test_id');

    $test = \App\Models\Tmms24Test::findOrFail($testId);

    $numero = $request->numero;
    $respuesta = $request->respuesta ?? null;

    Tmms24Respuesta::create([
    'alumno_id' => $test->alumno_id,
    'test_asignado_id' => $test->test_asignado_id,
    'pregunta_numero' => $numero,
    'respuesta' => $respuesta
]);

    if ($numero < 24) {
        return redirect()->route('tmms24.pregunta', $numero + 1);
    }

    return redirect()->route('tmms24.resumen');
}


    // Muestra resumen de respuestas
    public function resumen()
{
    $testId = session('tmms24_test_id');

    if (!$testId) {
        abort(403);
    }

    $test = \App\Models\Tmms24Test::findOrFail($testId);
    $alumno = \App\Models\Alumno::findOrFail($test->alumno_id);

    $respuestas = \App\Models\Tmms24Respuesta::with('pregunta')
        ->where('alumno_id', $test->alumno_id)
        ->where('test_asignado_id', $test->test_asignado_id)
        ->where('created_at', '>=', $test->started_at) // 🔥 CLAVE
        ->orderBy('pregunta_numero')
        ->get();

    return view('tmms24.finalizado', compact('alumno', 'respuestas'));
}


    // Finalmente guarda en BD (si deseas procesar más)
    public function finalizar()
{
    $testId = session('tmms24_test_id');

    if ($testId) {
        // 1. Obtener el test completo
        $test = \App\Models\Tmms24Test::find($testId);
        
        if ($test) {
            // 2. Actualizar test específico
            $test->update([
                'finished_at' => Carbon::now()
            ]);
            
            // 3. Marcar la asignación como completada
            $asignacion = AlumnoTestAsignacion::find($test->test_asignado_id);
            
            if ($asignacion) {
                $asignacion->marcarComoCompletado();
            }
        }
    }

    session()->forget([
        'tmms24_test_id',
        'tmms24_alumno',
        'tmms24_test_asignado',
        'tmms24_pregunta_actual'
    ]);

    return redirect()->route('alumno.tests')
        ->with('success', '¡Has finalizado el TMMS-24 correctamente!');
}
    // Mostrar pantalla con instrucciones
public function instrucciones($alumnoId, $testAsignadoId)
{
    $alumno = \App\Models\Alumno::findOrFail($alumnoId);

    return view('tmms24.instrucciones', [
        'alumno' => $alumno,
        'testAsignadoId' => $testAsignadoId
    ]);
}
 public function verInforme(Alumno $alumno, Tmms24Test $intento)
    {
        // Seguridad
        if ($intento->alumno_id !== $alumno->id) {
            abort(403);
        }

        // Obtener el género de la sesión o usar el del alumno por defecto
        $generoVisualizacion = session('genero_informe_tmms24', $alumno->sexo ?? 'hombre');

        // Nombre del test
        $nombreTest = 'TMMS-24';

        // Todas las preguntas
        $preguntas = \App\Models\Tmms24Pregunta::orderBy('numero')->get();

        // Respuestas del intento
        $respuestas = Tmms24Respuesta::where('alumno_id', $alumno->id)
            ->where('test_asignado_id', $intento->test_asignado_id)
            ->whereBetween('created_at', [
                $intento->started_at,
                $intento->finished_at
            ])
            ->get()
            ->keyBy('pregunta_numero');

        // Unir preguntas + respuestas
        $preguntasConRespuestas = $preguntas->map(function ($pregunta) use ($respuestas) {
            return [
                'numero' => $pregunta->numero,
                'texto' => $pregunta->texto,
                'respuesta' => $respuestas[$pregunta->numero]->respuesta ?? null,
            ];
        });

        // Cálculo de factores
        $percepcion   = $preguntasConRespuestas->whereBetween('numero', [1, 8])->sum('respuesta');
        $comprension  = $preguntasConRespuestas->whereBetween('numero', [9, 16])->sum('respuesta');
        $regulacion   = $preguntasConRespuestas->whereBetween('numero', [17, 24])->sum('respuesta');

        // Interpretación según el género seleccionado
        $interpretacion = [
            'percepcion'  => $this->interpretarPercepcion($percepcion, $generoVisualizacion),
            'comprension' => $this->interpretarComprension($comprension, $generoVisualizacion),
            'regulacion'  => $this->interpretarRegulacion($regulacion, $generoVisualizacion),
        ];

        // Datos para gráfica
        $grafica = [
            'labels' => ['Percepción', 'Comprensión', 'Regulación'],
            'data'   => [$percepcion, $comprension, $regulacion],
        ];

        return view('psico.resultados.tmms24', compact(
            'nombreTest',
            'alumno',
            'intento',
            'preguntasConRespuestas',
            'percepcion',
            'comprension',
            'regulacion',
            'interpretacion',
            'grafica',
            'generoVisualizacion'
        ));
    }

    /**
     * Cambia el género de visualización del informe
     */
    public function cambiarGeneroInforme(Request $request, Alumno $alumno, Tmms24Test $intento)
    {
        $request->validate([
            'genero' => 'required|in:hombre,mujer'
        ]);

        // Guardar el género en la sesión
        session(['genero_informe_tmms24' => $request->genero]);

        // Redirigir de vuelta al informe
        return redirect()->route('psico.tmms24.informe', [$alumno, $intento]);
    }

    /**
     * Interpreta la puntuación de percepción según el género
     */
    private function interpretarPercepcion($puntaje, $sexo)
    {
        if ($sexo === 'hombre') {
            if ($puntaje < 21) return 'Debe mejorar su percepción: presta poca atención';
            if ($puntaje <= 32) return 'Adecuada percepción';
            return 'Debe mejorar su percepción: presta demasiada atención';
        }

        // Mujer
        if ($puntaje < 24) return 'Debe mejorar su percepción: presta poca atención';
        if ($puntaje <= 35) return 'Adecuada percepción';
        return 'Debe mejorar su percepción: presta demasiada atención';
    }

    /**
     * Interpreta la puntuación de comprensión según el género
     */
    private function interpretarComprension($puntaje, $sexo)
    {
        if ($sexo === 'hombre') {
            if ($puntaje < 25) return 'Debe mejorar su comprensión';
            if ($puntaje <= 35) return 'Adecuada comprensión';
            return 'Excelente comprensión';
        }

        // Mujer
        if ($puntaje < 23) return 'Debe mejorar su comprensión';
        if ($puntaje <= 34) return 'Adecuada comprensión';
        return 'Excelente comprensión';
    }

    /**
     * Interpreta la puntuación de regulación según el género
     */
    private function interpretarRegulacion($puntaje, $sexo)
    {
        if ($sexo === 'hombre') {
            if ($puntaje < 23) return 'Debe mejorar su regulación';
            if ($puntaje <= 35) return 'Adecuada regulación';
            return 'Excelente regulación';
        }

        // Mujer
        if ($puntaje < 23) return 'Debe mejorar su regulación';
        if ($puntaje <= 34) return 'Adecuada regulación';
        return 'Excelente regulación';
    }

public function generarPdf(Alumno $alumno, Tmms24Test $intento)
{
    if ($intento->alumno_id !== $alumno->id) {
        abort(403);
    }

    // Obtener el género de la URL o de la sesión
    $generoVisualizacion = request()->get('genero', session('genero_informe_tmms24', $alumno->sexo ?? 'hombre'));

    // Preguntas
    $preguntas = Tmms24Pregunta::orderBy('numero')->get();

    // Respuestas del intento
    $respuestas = Tmms24Respuesta::where('alumno_id', $alumno->id)
        ->where('test_asignado_id', $intento->test_asignado_id)
        ->whereBetween('created_at', [
            $intento->started_at,
            $intento->finished_at
        ])
        ->get()
        ->keyBy('pregunta_numero');

    // Unir preguntas + respuestas
    $preguntasConRespuestas = $preguntas->map(function ($pregunta) use ($respuestas) {
        return [
            'numero' => $pregunta->numero,
            'texto' => $pregunta->texto,
            'respuesta' => isset($respuestas[$pregunta->numero])
                ? (int) $respuestas[$pregunta->numero]->respuesta
                : 0,
        ];
    });

    // Factores
    $percepcion  = $preguntasConRespuestas->whereBetween('numero', [1, 8])->sum('respuesta');
    $comprension = $preguntasConRespuestas->whereBetween('numero', [9, 16])->sum('respuesta');
    $regulacion  = $preguntasConRespuestas->whereBetween('numero', [17, 24])->sum('respuesta');

    // Interpretación usando el género seleccionado (NO el del alumno)
    $interpretacion = [
        'percepcion'  => $this->interpretarPercepcion($percepcion, $generoVisualizacion),
        'comprension' => $this->interpretarComprension($comprension, $generoVisualizacion),
        'regulacion'  => $this->interpretarRegulacion($regulacion, $generoVisualizacion),
    ];

    // PDF
    $pdf = Pdf::loadView('psico.pdf.tmms24', [
        'alumno'      => $alumno,
        'intento'     => $intento,
        'preguntas'   => $preguntasConRespuestas,
        'percepcion'  => $percepcion,
        'comprension' => $comprension,
        'regulacion'  => $regulacion,
        'interpretacion' => $interpretacion,
        'generoVisualizacion' => $generoVisualizacion, // Pasamos el género a la vista
    ]);

    $nombreArchivo = 'TMMS24_' . $alumno->matricula . '_' . 
                     ucfirst($generoVisualizacion) . '_' . 
                     now()->format('Ymd') . '.pdf';

    return $pdf->download($nombreArchivo);
}
}

