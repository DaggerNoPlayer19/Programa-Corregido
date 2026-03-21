<?php

namespace App\Http\Controllers;

use App\Models\Tmms24Pregunta;
use App\Models\Tmms24RespuestaProfesor;
use App\Models\Tmms24TestProfesor;
use Illuminate\Http\Request;
use App\Models\Profesor;
use App\Models\ProfesorTestAsignacion;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class Tmms24ProfesorController extends Controller
{
    // Inicia el test en la pregunta 1
    public function iniciar($profesorId, $testAsignadoId)
    {
        $test = Tmms24TestProfesor::create([
            'profesor_id' => $profesorId,
            'test_asignado_id' => $testAsignadoId,
            'started_at' => now(),
        ]);

        session([
            'tmms24_test_id_profesor' => $test->id,
            'tmms24_profesor_id' => $profesorId,
            'tmms24_test_asignado_profesor' => $testAsignadoId,
            'tmms24_pregunta_actual_profesor' => 1
        ]);

        return redirect()->route('tmms24.pregunta.profesor', 1);
    }

    // Muestra una pregunta según número
    public function mostrarPregunta($numero)
    {
        $pregunta = Tmms24Pregunta::where('numero', $numero)->firstOrFail();

        $profesorId = session('tmms24_profesor_id');
        $testAsignadoId = session('tmms24_test_asignado_profesor');

        return view('tmms24.pregunta_profesor', compact('pregunta', 'profesorId', 'testAsignadoId'));
    }

    // Guarda respuesta y avanza
    public function guardarRespuesta(Request $request)
    {
        $testId = session('tmms24_test_id_profesor');

        $test = Tmms24TestProfesor::findOrFail($testId);

        $numero = $request->numero;
        $respuesta = $request->respuesta ?? null;

        Tmms24RespuestaProfesor::create([
            'profesor_id' => $test->profesor_id,
            'test_asignado_id' => $test->test_asignado_id,
            'pregunta_numero' => $numero,
            'respuesta' => $respuesta
        ]);

        if ($numero < 24) {
            return redirect()->route('tmms24.pregunta.profesor', $numero + 1);
        }

        return redirect()->route('tmms24.resumen.profesor');
    }

    // Muestra resumen de respuestas
    public function resumen()
    {
        $testId = session('tmms24_test_id_profesor');

        if (!$testId) {
            abort(403);
        }

        $test = Tmms24TestProfesor::findOrFail($testId);
        $profesor = Profesor::findOrFail($test->profesor_id);

        $respuestas = Tmms24RespuestaProfesor::with('pregunta')
            ->where('profesor_id', $test->profesor_id)
            ->where('test_asignado_id', $test->test_asignado_id)
            ->where('created_at', '>=', $test->started_at)
            ->orderBy('pregunta_numero')
            ->get();

        return view('tmms24.finalizado_profesor', compact('profesor', 'respuestas'));
    }

    // Finalmente guarda en BD
    public function finalizar()
{
    $testId = session('tmms24_test_id_profesor');

    if ($testId) {
        // Actualizar test específico
        \App\Models\Tmms24TestProfesor::where('id', $testId)->update([
            'finished_at' => Carbon::now()
        ]);
        
        // Obtener la asignación y marcarla como completada
        $test = \App\Models\Tmms24TestProfesor::find($testId);
        if ($test) {
            $asignacion = ProfesorTestAsignacion::find($test->test_asignado_id);
            if ($asignacion) {
                $asignacion->marcarComoCompletado();
            }
        }
    }

    session()->forget([
        'tmms24_test_id_profesor',
        'tmms24_profesor_id',
        'tmms24_test_asignado_profesor',
        'tmms24_pregunta_actual_profesor'
    ]);

    return redirect()->route('profesor.tests')
        ->with('success', '¡Has finalizado el TMMS-24 correctamente!');
}

    // Mostrar pantalla con instrucciones
    public function instrucciones($profesorId, $testAsignadoId)
    {
        $profesor = Profesor::findOrFail($profesorId);

        return view('tmms24.instrucciones_profesor', [
            'profesor' => $profesor,
            'testAsignadoId' => $testAsignadoId
        ]);
    }
    public function verInforme(Profesor $profesor, Tmms24TestProfesor $intento)
    {
        // Seguridad
        if ($intento->profesor_id !== $profesor->id) {
            abort(403);
        }

        // Obtener el género de la sesión o usar el del profesor por defecto
        $generoVisualizacion = session('genero_informe_tmms24_profesor', $profesor->sexo ?? 'hombre');

        // Nombre del test
        $nombreTest = 'TMMS-24 (Profesor)';

        // Todas las preguntas
        $preguntas = Tmms24Pregunta::orderBy('numero')->get();

        // Respuestas del intento
        $respuestas = Tmms24RespuestaProfesor::where('profesor_id', $profesor->id)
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

        return view('psicoprofe.resultados.tmms24', compact(
            'nombreTest',
            'profesor',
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
     * Cambia el género de visualización del informe de profesor
     */
    public function cambiarGeneroInforme(Request $request, Profesor $profesor, Tmms24TestProfesor $intento)
    {
        $request->validate([
            'genero' => 'required|in:hombre,mujer'
        ]);

        // Guardar el género en la sesión (con clave diferente para profesores)
        session(['genero_informe_tmms24_profesor' => $request->genero]);

        // Redirigir de vuelta al informe
        return redirect()->route('psicoprofe.tmms24.informe', [$profesor, $intento]);
    }

    /**
     * Interpreta la puntuación de percepción según el género
     */
    private function interpretarPercepcion($puntaje, $sexo)
    {
        if ($sexo === 'hombre') {
            if ($puntaje < 21) return 'Debe mejorar su percepción (poca atención)';
            if ($puntaje <= 32) return 'Adecuada percepción';
            return 'Debe mejorar su percepción (demasiada atención)';
        }

        // Mujer
        if ($puntaje < 24) return 'Debe mejorar su percepción (poca atención)';
        if ($puntaje <= 35) return 'Adecuada percepción';
        return 'Debe mejorar su percepción (demasiada atención)';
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


public function generarPdf(Profesor $profesor, Tmms24TestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    // Obtener el género de la URL o de la sesión
    $generoVisualizacion = request()->get('genero', session('genero_informe_tmms24_profesor', $profesor->sexo ?? 'hombre'));

    // Preguntas
    $preguntas = Tmms24Pregunta::orderBy('numero')->get();

    // Respuestas del intento
    $respuestas = Tmms24RespuestaProfesor::where('profesor_id', $profesor->id)
        ->where('test_asignado_id', $intento->test_asignado_id)
        ->whereBetween('created_at', [
            $intento->started_at,
            $intento->finished_at
        ])
        ->get()
        ->keyBy('pregunta_numero');

    // Unir preguntas + respuestas (convertir respuesta a entero para sumar correctamente)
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

    // Interpretación usando el género seleccionado (NO el del profesor)
    $interpretacion = [
        'percepcion'  => $this->interpretarPercepcion($percepcion, $generoVisualizacion),
        'comprension' => $this->interpretarComprension($comprension, $generoVisualizacion),
        'regulacion'  => $this->interpretarRegulacion($regulacion, $generoVisualizacion),
    ];

    // Para la vista, necesitamos las respuestas originales para mostrar "Sin contestar"
    $preguntasVista = $preguntas->map(function ($pregunta) use ($respuestas) {
        return [
            'numero' => $pregunta->numero,
            'texto' => $pregunta->texto,
            'respuesta' => isset($respuestas[$pregunta->numero]) 
                ? (int) $respuestas[$pregunta->numero]->respuesta 
                : null,
        ];
    });

    // PDF
    $pdf = Pdf::loadView('psicoprofe.pdf.tmms24', [
        'profesor'      => $profesor,
        'intento'       => $intento,
        'preguntas'     => $preguntasVista, 
        'percepcion'    => $percepcion,
        'comprension'   => $comprension,
        'regulacion'    => $regulacion,
        'interpretacion' => $interpretacion,
        'generoVisualizacion' => $generoVisualizacion, 
    ]);

    $nombreArchivo = 'TMMS24_Profesor_' . $profesor->numero_empleado . '_' . 
                     ucfirst($generoVisualizacion) . '_' . 
                     now()->format('Ymd_His') . '.pdf';

    return $pdf->download($nombreArchivo);
}
}
