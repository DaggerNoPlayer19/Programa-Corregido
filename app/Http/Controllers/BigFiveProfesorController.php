<?php

namespace App\Http\Controllers;

use App\Models\BigFivePregunta;
use App\Models\BigFiveRespuestaProfesor;
use App\Models\BigFiveTestProfesor;
use App\Models\ProfesorTestAsignacion;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Profesor;
use Barryvdh\DomPDF\Facade\Pdf;

class BigFiveProfesorController extends Controller
{
    // 🔹 Inicia el test en la pregunta 1
    public function iniciar($profesorId, $testAsignadoId)
    {
        // 1️⃣ Crear intento del test
        $test = BigFiveTestProfesor::create([
            'profesor_id' => $profesorId,
            'test_asignado_id' => $testAsignadoId,
            'started_at' => Carbon::now(),
            'tiempo_total_minutos' => 25
        ]);

        // 2️⃣ Guardar datos en sesión
        session([
            'bigfive_profesor' => $profesorId,
            'bigfive_test_id_profesor' => $test->id,
            'bigfive_test_asignado_profesor' => $testAsignadoId,
            'bigfive_pregunta_actual_profesor' => 1
        ]);

        // 3️⃣ Redirigir a la primera pregunta
        return redirect()->route('bigfive.pregunta.profesor', 1);
    }

    // 🔹 Mostrar pregunta
    public function mostrarPregunta($numero)
    {
        $pregunta = BigFivePregunta::orderBy('id')
            ->skip($numero - 1)
            ->firstOrFail();

        return view('bigfive.pregunta-profesor', [
            'pregunta' => $pregunta,
            'numero' => $numero
        ]);
    }

    // 🔹 Guardar respuesta y avanzar
    public function guardarRespuesta(Request $request)
    {
        $testId   = session('bigfive_test_id_profesor');
        $profesorId = session('bigfive_profesor');

        $numero    = $request->numero;
        $respuesta = $request->respuesta ?? null;

        // 🔑 obtener la pregunta REAL
        $pregunta = BigFivePregunta::orderBy('id')
            ->skip($numero - 1)
            ->firstOrFail();

        // 💾 Guardar respuesta
        BigFiveRespuestaProfesor::updateOrCreate(
            [
                'test_id'     => $testId,
                'profesor_id' => $profesorId,
                'pregunta_id' => $pregunta->id,
            ],
            [
                'respuesta' => $respuesta
            ]
        );

        // 👉 Si NO es la última pregunta, continuar normal
        if ($numero < 25) {
            return redirect()->route('bigfive.pregunta.profesor', $numero + 1);
        }

        // 🏁 FINALIZAR TEST (pregunta 25) - CUANDO TERMINA LA ÚLTIMA PREGUNTA
        $test = BigFiveTestProfesor::find($testId);
        if ($test) {
            $test->update(['finished_at' => now()]);
            
            // 🔴 MARCAR ASIGNACIÓN COMO COMPLETADA
            $asignacion = ProfesorTestAsignacion::find($test->test_asignado_id);
            if ($asignacion) {
                $asignacion->update([
                    'estado' => 'completado',
                    'completado' => true,
                    'puede_reintentar' => false
                ]);
            }
        }

        // Limpiar progreso de pregunta
        session()->forget('bigfive_pregunta_actual_profesor');

        return redirect()->route('bigfive.resumen.profesor');
    }

    public function resumen()
    {
        $profesorId = session('bigfive_profesor');
        $testId   = session('bigfive_test_id_profesor');

        if (!$profesorId || !$testId) {
            abort(403);
        }

        $profesor = Profesor::findOrFail($profesorId);

        $respuestas = BigFiveRespuestaProfesor::with('pregunta')
            ->where('profesor_id', $profesorId)
            ->where('test_id', $testId)
            ->orderBy('pregunta_id')
            ->get();

        return view('bigfive.finalizado-profesor', compact('profesor', 'respuestas'));
    }

    // 🔹 Finalizar test - CUANDO PRESIONA EL BOTÓN "FINALIZAR TEST"
    public function finalizar()
    {
        $testId = session('bigfive_test_id_profesor');

        if ($testId) {
            $test = BigFiveTestProfesor::find($testId);
            
            if ($test) {
                // 1. Marcar test como finalizado
                $test->update(['finished_at' => now()]);
                
                // 2. 🔴 MARCAR ASIGNACIÓN COMO COMPLETADA
                $asignacion = ProfesorTestAsignacion::find($test->test_asignado_id);
                if ($asignacion) {
                    $asignacion->update([
                        'estado' => 'completado',
                        'completado' => true,
                        'puede_reintentar' => false
                    ]);
                }
            }
        }

        // Limpiar sesión
        session()->forget([
            'bigfive_profesor',
            'bigfive_test_asignado_profesor',
            'bigfive_test_id_profesor',
            'bigfive_pregunta_actual_profesor'
        ]);

        return redirect()->route('profesor.tests')
            ->with('success', '¡Has finalizado el Big Five correctamente!');
    }
    
    public function instrucciones($profesorId, $testAsignadoId)
    {
        $profesor = Profesor::findOrFail($profesorId);

        return view('bigfive.instrucciones-profesor', [
            'profesor' => $profesor,
            'testAsignadoId' => $testAsignadoId
        ]);
    }
    public function verInforme(Profesor $profesor, BigFiveTestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    // 1️⃣ Obtener todas las preguntas
    $preguntas = BigFivePregunta::orderBy('id')->get();

    // 2️⃣ Obtener respuestas del intento
    $respuestas = BigFiveRespuestaProfesor::where('test_id', $intento->id)
        ->where('profesor_id', $profesor->id)
        ->get()
        ->keyBy('pregunta_id');

    // 3️⃣ Reactivos invertidos
    $invertidas = [6,7,8,9,10,15,16,19,20,24];

    // 4️⃣ Grupos Big Five
    $grupos = [
        'Extraversión' => [1,6,11,16,21],
        'Afabilidad' => [2,7,12,17,22],
        'Meticulosidad' => [3,8,13,18,23],
        'Estabilidad Emocional' => [4,9,14,19,24],
        'Apertura' => [5,10,15,20,25],
    ];

    $resultados = [];
    $puntajeTotal = 0;

    // 5️⃣ Calcular puntajes por grupo
    foreach ($grupos as $nombre => $items) {
        $suma = 0;

        foreach ($items as $numeroPregunta) {
            $pregunta = $preguntas[$numeroPregunta - 1] ?? null;

            if (!$pregunta) continue;

            $respuesta = $respuestas[$pregunta->id]->respuesta ?? null;

            if ($respuesta !== null) {
                if (in_array($numeroPregunta, $invertidas)) {
                    $respuesta = 6 - $respuesta;
                }
                $suma += $respuesta;
            }
        }

        $resultados[$nombre] = $suma;
        $puntajeTotal += $suma;
    }

    // 6️⃣ Detalle de preguntas
    $detallePreguntas = [];

    foreach ($preguntas as $index => $pregunta) {
        $respuesta = $respuestas[$pregunta->id]->respuesta ?? null;

        $detallePreguntas[] = [
            'numero' => $index + 1,
            'texto' => $pregunta->texto_pregunta,
            'respuesta' => $respuesta ? $respuesta : 'Sin contestar'
        ];
    }

    return view(
        'psicoprofe.resultados.bigfive',
        compact(
            'profesor',
            'intento',
            'resultados',
            'puntajeTotal',
            'detallePreguntas'
        )
    );
}

public function generarPDF(Profesor $profesor, BigFiveTestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    // 🔁 MISMA LÓGICA QUE verInforme()
    $preguntas = BigFivePregunta::orderBy('id')->get();

    $respuestas = BigFiveRespuestaProfesor::where('test_id', $intento->id)
        ->where('profesor_id', $profesor->id)
        ->get()
        ->keyBy('pregunta_id');

    $invertidas = [6,7,8,9,10,15,16,19,20,24];

    $grupos = [
        'Extraversión' => [1,6,11,16,21],
        'Afabilidad' => [2,7,12,17,22],
        'Meticulosidad' => [3,8,13,18,23],
        'Estabilidad Emocional' => [4,9,14,19,24],
        'Apertura' => [5,10,15,20,25],
    ];

    $resultados = [];
    $puntajeTotal = 0;

    foreach ($grupos as $nombre => $items) {
        $suma = 0;
        foreach ($items as $numero) {
            $pregunta = $preguntas[$numero - 1] ?? null;
            if (!$pregunta) continue;

            $respuesta = $respuestas[$pregunta->id]->respuesta ?? null;

            if ($respuesta !== null) {
                if (in_array($numero, $invertidas)) {
                    $respuesta = 6 - $respuesta;
                }
                $suma += $respuesta;
            }
        }
        $resultados[$nombre] = $suma;
        $puntajeTotal += $suma;
    }

    $detallePreguntas = [];

    foreach ($preguntas as $index => $pregunta) {
        $respuesta = $respuestas[$pregunta->id]->respuesta ?? null;

        $detallePreguntas[] = [
            'numero' => $index + 1,
            'texto' => $pregunta->texto_pregunta,
            'respuesta' => $respuesta ? $respuesta : 'Sin contestar'
        ];
    }

    $pdf = Pdf::loadView(
        'psicoprofe.pdf.bigfive',
        compact(
            'profesor',
            'intento',
            'resultados',
            'puntajeTotal',
            'detallePreguntas'
        )
    )->setPaper('A4', 'portrait');

    return $pdf->download(
        'BigFive_Profesor_' . $profesor->numero_empleado . '.pdf'
    );
}
}