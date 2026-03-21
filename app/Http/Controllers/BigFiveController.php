<?php

namespace App\Http\Controllers;

use App\Models\BigFivePregunta;
use App\Models\BigFiveRespuesta;
use App\Models\BigFiveTest;
use App\Models\AlumnoTestAsignacion; 
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Alumno;
use Barryvdh\DomPDF\Facade\Pdf;
use Amenadiel\JpGraph\Graph;
use Amenadiel\JpGraph\Plot\BarPlot;


class BigFiveController extends Controller
{
    // 🔹 Inicia el test en la pregunta 1
    public function iniciar($alumnoId, $testAsignadoId)
    {
        // 1️⃣ Crear intento del test CON test_asignado_id
        $test = BigFiveTest::create([
            'alumno_id' => $alumnoId,
            'test_asignado_id' => $testAsignadoId,
            'started_at' => Carbon::now(),
            'tiempo_total_minutos' => 25
        ]);

        // 2️⃣ Guardar datos en sesión
        session([
            'bigfive_alumno' => $alumnoId,
            'bigfive_test_id' => $test->id,
            'bigfive_test_asignado_id' => $testAsignadoId, 
            'bigfive_pregunta_actual' => 1
        ]);

        // 3️⃣ Redirigir a la primera pregunta
        return redirect()->route('bigfive.pregunta', 1);
    }

    // 🔹 Mostrar pregunta
    public function mostrarPregunta($numero)
    {
        $pregunta = BigFivePregunta::orderBy('id')
            ->skip($numero - 1)
            ->firstOrFail();

        return view('bigfive.pregunta', [
            'pregunta' => $pregunta,
            'numero' => $numero
        ]);
    }

    // 🔹 Guardar respuesta y avanzar
    public function guardarRespuesta(Request $request)
    {
        $testId   = session('bigfive_test_id');
        $alumnoId = session('bigfive_alumno');
        $testAsignadoId = session('bigfive_test_asignado_id'); 

        $numero    = $request->numero;
        $respuesta = $request->respuesta ?? null;

        // 🔑 obtener la pregunta REAL
        $pregunta = BigFivePregunta::orderBy('id')
            ->skip($numero - 1)
            ->firstOrFail();

        // 💾 Guardar respuesta
        BigFiveRespuesta::updateOrCreate(
            [
                'test_id'     => $testId,
                'alumno_id'   => $alumnoId,
                'pregunta_id' => $pregunta->id,
            ],
            [
                'respuesta' => $respuesta
            ]
        );

        // 👉 Si NO es la última pregunta, continuar normal
        if ($numero < 25) {
            return redirect()->route('bigfive.pregunta', $numero + 1);
        }

        // 🏁 FINALIZAR TEST (pregunta 25) - CUANDO CONTESTA LA ÚLTIMA
        $test = BigFiveTest::find($testId);
        if ($test) {
            $test->update(['finished_at' => now()]);
            
            // 🔴 MARCAR ASIGNACIÓN COMO COMPLETADA
            $asignacion = AlumnoTestAsignacion::find($testAsignadoId);
            if (!$asignacion && $test->test_asignado_id) {
                // Como respaldo, buscar por test_asignado_id del test
                $asignacion = AlumnoTestAsignacion::find($test->test_asignado_id);
            }
            
            if ($asignacion) {
                $asignacion->update([
                    'estado' => 'completado',
                    'completado' => true,
                    'puede_reintentar' => false
                ]);
            }
        }

        // Limpiar progreso de pregunta
        session()->forget('bigfive_pregunta_actual');

        return redirect()->route('bigfive.resumen');
    }

    public function resumen()
    {
        $alumnoId = session('bigfive_alumno');
        $testId   = session('bigfive_test_id');

        if (!$alumnoId || !$testId) {
            abort(403);
        }

        $alumno = Alumno::findOrFail($alumnoId);

        $respuestas = BigFiveRespuesta::with('pregunta')
            ->where('alumno_id', $alumnoId)
            ->where('test_id', $testId)
            ->orderBy('pregunta_id')
            ->get();

        return view('bigfive.finalizado', compact('alumno', 'respuestas'));
    }

    // 🔹 Finalizar test - CUANDO PRESIONA EL BOTÓN "FINALIZAR TEST"
    public function finalizar()
    {
        $testId = session('bigfive_test_id');
        $testAsignadoId = session('bigfive_test_asignado_id');

        if ($testId) {
            $test = BigFiveTest::find($testId);
            
            if ($test) {
                // 1. Marcar test como finalizado
                $test->update(['finished_at' => now()]);
                
                // 2. 🔴 MARCAR ASIGNACIÓN COMO COMPLETADA
                $asignacion = AlumnoTestAsignacion::find($testAsignadoId);
                if (!$asignacion && $test->test_asignado_id) {
                    // Como respaldo, buscar por test_asignado_id del test
                    $asignacion = AlumnoTestAsignacion::find($test->test_asignado_id);
                }
                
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
            'bigfive_alumno',
            'bigfive_test_asignado_id',
            'bigfive_test_id',
            'bigfive_pregunta_actual'
        ]);

        return redirect()->route('alumno.tests')
            ->with('success', '¡Has finalizado el Big Five correctamente!');
    }
    
    public function instrucciones($alumnoId, $testAsignadoId)
    {
        $alumno = Alumno::findOrFail($alumnoId);

        return view('bigfive.instrucciones', [
            'alumno' => $alumno,
            'testAsignadoId' => $testAsignadoId
        ]);
    }

public function verInforme(Alumno $alumno, BigFiveTest $intento)
{
    if ($intento->alumno_id !== $alumno->id) {
        abort(403);
    }

    // 1️⃣ Obtener todas las preguntas
    $preguntas = BigFivePregunta::orderBy('id')->get();

    // 2️⃣ Obtener respuestas del intento
    $respuestas = BigFiveRespuesta::where('test_id', $intento->id)
        ->where('alumno_id', $alumno->id)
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
        'psico.resultados.bigfive',
        compact(
            'alumno',
            'intento',
            'resultados',
            'puntajeTotal',
            'detallePreguntas'
        )
    );
}
public function generarPDF(Alumno $alumno, BigFiveTest $intento)
{
    if ($intento->alumno_id !== $alumno->id) {
        abort(403);
    }

    // 🔁 MISMA LÓGICA QUE verInforme()
    $preguntas = BigFivePregunta::orderBy('id')->get();

    $respuestas = BigFiveRespuesta::where('test_id', $intento->id)
        ->where('alumno_id', $alumno->id)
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
        'psico.pdf.bigfive',
        compact(
            'alumno',
            'intento',
            'resultados',
            'puntajeTotal',
            'detallePreguntas'
        )
    )->setPaper('A4', 'portrait');

    return $pdf->download(
        'BigFive_' . $alumno->matricula . '.pdf'
    );
}

}
