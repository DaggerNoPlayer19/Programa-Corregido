<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TermanTest;
use App\Models\TermanPregunta;
use App\Models\TermanRespuesta;
use Carbon\Carbon;
use App\Models\Alumno;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\AlumnoTestAsignacion;

class TermanController extends Controller
{
    /**
     * Mostrar pantalla con instrucciones
     */
    public function instrucciones($alumnoId, $testAsignadoId)
    {
        $alumno = Alumno::findOrFail($alumnoId);

        // 🔹 Guardar test_asignado_id en sesión para usarlo después
        session(['terman_test_asignado_id' => $testAsignadoId]);

        return view('terman.instrucciones', [
            'alumno' => $alumno,
            'testAsignadoId' => $testAsignadoId
        ]);
    }


     public function iniciar(Request $request)
    {
        // 🔹 Obtener test_asignado_id del formulario
        $testAsignadoId = $request->test_asignado_id;
        
        if (!$testAsignadoId) {
            // 🔹 Intentar obtener de la sesión si no viene del formulario
            $testAsignadoId = session('terman_test_asignado_id');
        }

        // 🔹 Crear test CON test_asignado_id
        $test = TermanTest::create([
            'alumno_id' => $request->alumno_id,
            'test_asignado_id' => $testAsignadoId, // 🔹 GUARDAR LA ASIGNACIÓN
            'nombre' => 'Test Terman',
            'descripcion' => 'Evaluación de aptitud intelectual',
            'started_at' => now(),
            'tiempo_total_minutos' => 40
        ]);

        // 🔹 Guardar test_asignado_id en sesión para usarlo después
        session(['terman_test_asignado_id_session' => $testAsignadoId]);

        return redirect()->route('terman.realizar', $test->id);
    }
   public function realizar($testId)
{
    $test = TermanTest::findOrFail($testId);

    if ($test->finished_at) {
        return redirect()->route('terman.resumen', $test->id);
    }

    // ⚠️ USAMOS test_id = 10 (el banco real de preguntas)
    $preguntas = TermanPregunta::with('opciones')
        ->where('test_id', 10)
        ->orderBy('serie')
        ->orderBy('id')
        ->get()
        ->groupBy('serie');

    if ($preguntas->isEmpty()) {
        dd("No hay preguntas para este test");
    }

    $inicio = Carbon::parse($test->started_at);
    $transcurrido = $inicio->diffInSeconds(now());
    $total = $test->tiempo_total_minutos * 60;
    $restante = max($total - $transcurrido, 0);

    if ($restante <= 0) {
        return redirect()->route('terman.finalizar', $test->id);
    }

    return view('terman.realizar', compact('test','preguntas','restante'));
}



    public function guardarRespuesta(Request $request)
    {
        TermanRespuesta::updateOrCreate(
            [
                'test_id' => $request->test_id,
                'pregunta_id' => $request->pregunta_id,
                'alumno_id' => $request->alumno_id,
            ],
            [
                'respuesta' => $request->respuesta,
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function finalizar($testId)
    {
        $test = TermanTest::findOrFail($testId);

        // 🔹 Obtener test_asignado_id (de la sesión o del test)
        $testAsignadoId = session('terman_test_asignado_id_session');
        if (!$testAsignadoId && $test->test_asignado_id) {
            $testAsignadoId = $test->test_asignado_id;
        }

        // 1. Obtener preguntas reales del banco base
        $preguntas = TermanPregunta::where('test_id', 10)->get();

        // 2. Asegurar que todas las preguntas tengan registro de respuesta
        foreach ($preguntas as $pregunta) {
            $existe = TermanRespuesta::where('test_id', $test->id)
                ->where('alumno_id', $test->alumno_id)
                ->where('pregunta_id', $pregunta->id)
                ->exists();

            if (!$existe) {
                TermanRespuesta::create([
                    'test_id' => $test->id,
                    'alumno_id' => $test->alumno_id,
                    'pregunta_id' => $pregunta->id,
                    'respuesta' => null
                ]);
            }
        }

        // 3. Actualizar test
        $test->update([
            'finished_at' => now()
        ]);
        
        // 4. 🔴 MARCAR ASIGNACIÓN COMO COMPLETADA
        if ($testAsignadoId) {
            $asignacion = AlumnoTestAsignacion::find($testAsignadoId);
        } else {
            // 🔹 Buscar por alumno_id y test_numero como respaldo
            $asignacion = AlumnoTestAsignacion::where('alumno_id', $test->alumno_id)
                ->where('test_numero', 'test_terman')
                ->first();
        }
        
        if ($asignacion) {
            $asignacion->update([
                'estado' => 'completado',
                'completado' => true,
                'puede_reintentar' => false
            ]);
        }
        // 5. Limpiar sesión
        session()->forget('terman_test_asignado_id_session');

        // 6. Redirigir al resumen
        return redirect()->route('terman.resumen', $test->id);
    }



    public function resumen($testId)
{
    $test = TermanTest::findOrFail($testId);
    $alumno = \App\Models\Alumno::findOrFail($test->alumno_id);

    $respuestas = TermanRespuesta::with('pregunta')
        ->where('terman_respuestas.test_id', $testId)
        ->join('terman_preguntas','terman_respuestas.pregunta_id','=','terman_preguntas.id')
        ->orderBy('terman_preguntas.serie')
        ->orderBy('terman_preguntas.id')
        ->select('terman_respuestas.*')
        ->get();

    return view('terman.resumen', compact('test','alumno','respuestas'));
}

      public function verInforme(Alumno $alumno, TermanTest $intento)
    {
        if ($intento->alumno_id !== $alumno->id) {
            abort(403);
        }

        // Obtener todas las preguntas con sus opciones
         $preguntas = TermanPregunta::with('opciones')
        ->orderByRaw("FIELD(serie, 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X')")
        ->orderBy('id')
        ->get();


        // Obtener respuestas del alumno
        $respuestas = TermanRespuesta::where('test_id', $intento->id)
            ->where('alumno_id', $alumno->id)
            ->get()
            ->keyBy('pregunta_id');

        // Procesar cada serie
        $resultados = [];
        $puntajeTotal = 0;
        $series = $preguntas->groupBy('serie');

        foreach ($series as $serie => $preguntasSerie) {
            $aciertos = 0;
            $errores = 0;
            $totalPreguntasSerie = $preguntasSerie->count();
            
            foreach ($preguntasSerie as $pregunta) {
                $respuesta = $respuestas[$pregunta->id] ?? null;
                
                if (!$respuesta || !$respuesta->respuesta) {
                    // Pregunta sin contestar - se cuenta como error para series que restan
                    if (in_array($serie, ['III', 'VI', 'VIII'])) {
                        $errores++;
                    }
                    continue;
                }

                // Obtener respuestas correctas
                $correctas = $pregunta->opciones
                    ->where('es_correcta', 1)
                    ->pluck('letra')
                    ->toArray();
                sort($correctas);

                // Verificar si es una pregunta de doble respuesta (contiene coma)
                $esDobleRespuesta = str_contains($respuesta->respuesta, ',');
                
                if ($esDobleRespuesta) {
                    // Para preguntas de doble respuesta, se requiere que ambas sean correctas
                    $respuestasAlumno = array_map('trim', explode(',', $respuesta->respuesta));
                    sort($respuestasAlumno);
                    
                    if ($respuestasAlumno == $correctas) {
                        $aciertos++;
                    } else {
                        if (in_array($serie, ['III', 'VI', 'VIII'])) {
                            $errores++;
                        }
                    }
                } else {
                    // Para preguntas de respuesta simple
                    if (in_array($respuesta->respuesta, $correctas)) {
                        $aciertos++;
                    } else {
                        if (in_array($serie, ['III', 'VI', 'VIII'])) {
                            $errores++;
                        }
                    }
                }
            }

            // Calcular puntaje de la serie según las reglas específicas
            $puntajeSerie = $this->calcularPuntajeSerie($serie, $aciertos, $errores, $totalPreguntasSerie);
            
            // Obtener interpretación de la serie (ALTA/BAJA)
            $interpretacion = $this->interpretarSerie($serie, $puntajeSerie);
            
            // Obtener rango de la serie según tabla
            $rango = $this->obtenerRangoSerie($serie, $puntajeSerie);
            
            // Calcular porcentaje de eficiencia
            $porcentajeEficiencia = $totalPreguntasSerie > 0 
                ? round(($aciertos / $totalPreguntasSerie) * 100, 2) 
                : 0;

            $resultados[$serie] = [
                'puntaje' => $puntajeSerie,
                'aciertos' => $aciertos,
                'errores' => $errores,
                'total' => $totalPreguntasSerie,
                'interpretacion' => $interpretacion,
                'rango' => $rango,
                'porcentaje_eficiencia' => $porcentajeEficiencia,
                'descripcion' => $this->getDescripcionSerie($serie),
            ];

            $puntajeTotal += $puntajeSerie;
        }

        // Calcular edad mental
        $edadMental = $this->calcularEdadMental($puntajeTotal);
        
        // Calcular CI
        $ci = $this->calcularCI($edadMental, $alumno->fecha_nacimiento, $intento->finished_at ?? now());
        
        // Obtener diagnóstico por CI
        $diagnosticoCI = $this->obtenerDiagnosticoCI($ci);

        // Preparar detalle de preguntas para la vista
        $detallePreguntas = $preguntas->map(function ($pregunta, $index) use ($respuestas) {
            $respuesta = $respuestas[$pregunta->id] ?? null;
            $correctas = $pregunta->opciones
                ->where('es_correcta', 1)
                ->pluck('letra')
                ->toArray();
            
            return [
                'numero' => $index + 1, // Usar índice + 1 como número de pregunta
                'serie' => $pregunta->serie,
                'texto' => $pregunta->texto,
                'respuesta' => $respuesta?->respuesta ?? 'Sin contestar',
                'correcta' => implode(', ', $correctas),
                'es_correcta' => $this->verificarRespuestaCorrecta($respuesta, $correctas),
            ];
        });

        return view('psico.resultados.terman', compact(
            'alumno',
            'intento',
            'resultados',
            'puntajeTotal',
            'edadMental',
            'ci',
            'diagnosticoCI',
            'detallePreguntas'
        ));
    }

    /**
     * Calcula el puntaje de una serie según las reglas específicas
     */
    private function calcularPuntajeSerie($serie, $aciertos, $errores, $totalPreguntas)
    {
        switch ($serie) {
            case 'II':  // JUICIO
            case 'V':   // CONCENTRACIÓN
            case 'X':   // ATENCIÓN
                return $aciertos * 2;
                
            case 'III': // VOCABULARIO
            case 'VI':  // ANÁLISIS
            case 'VIII': // PLANEACIÓN
                // Se resta el número de respuestas incorrectas
                return max(0, $aciertos - $errores);
                
            default:
                return $aciertos;
        }
    }

    /**
     * Interpreta el resultado de cada serie (ALTA/BAJA)
     */
    private function interpretarSerie($serie, $puntaje)
    {
        // Definir puntos de corte por serie (valores aproximados)
        $puntosCorte = [
            'I' => 8, 'II' => 12, 'III' => 15, 'IV' => 8, 'V' => 10,
            'VI' => 8, 'VII' => 8, 'VIII' => 7, 'IX' => 8, 'X' => 10
        ];
        
        $corte = $puntosCorte[$serie] ?? 8;
        
        return $puntaje >= $corte ? 'ALTA' : 'BAJA';
    }

    /**
     * Obtiene el rango de la serie según la tabla proporcionada
     */
    private function obtenerRangoSerie($serie, $puntaje)
    {
        $tablaRangos = [
            'I' => [
                'MUY ALTO' => [16],
                'ALTO' => [15],
                'PROMEDIO ALTO' => [14],
                'PROMEDIO' => [12, 13],
                'PROMEDIO BAJO' => [10, 11],
                'BAJO' => [8, 9],
                'MUY BAJO' => [7],
            ],
            'II' => [
                'MUY ALTO' => [22],
                'ALTO' => [20],
                'PROMEDIO ALTO' => [18],
                'PROMEDIO' => [12, 13, 14, 15, 16],
                'PROMEDIO BAJO' => [10],
                'BAJO' => [8],
                'MUY BAJO' => [6],
            ],
            'III' => [
                'MUY ALTO' => [29, 30],
                'ALTO' => [27, 28],
                'PROMEDIO ALTO' => [25, 26],
                'PROMEDIO' => [19, 20, 21, 22, 23, 24],
                'PROMEDIO BAJO' => [15, 16],
                'BAJO' => [10, 11, 12, 13, 14],
                'MUY BAJO' => [9],
            ],
            'IV' => [
                'MUY ALTO' => [18],
                'ALTO' => [16, 17],
                'PROMEDIO ALTO' => [14, 15],
                'PROMEDIO' => [10, 11, 12, 13],
                'PROMEDIO BAJO' => [7, 8, 9],
                'BAJO' => [6],
                'MUY BAJO' => [5],
            ],
            'V' => [
                'MUY ALTO' => [24],
                'ALTO' => [22],
                'PROMEDIO ALTO' => [18, 19, 20],
                'PROMEDIO' => [10, 11, 12, 13, 14, 15, 16],
                'PROMEDIO BAJO' => [8],
                'BAJO' => [6],
                'MUY BAJO' => [4],
            ],
            'VI' => [
                'MUY ALTO' => [20],
                'ALTO' => [18, 19],
                'PROMEDIO ALTO' => [15, 16, 17],
                'PROMEDIO' => [9, 10, 11, 12, 13, 14],
                'PROMEDIO BAJO' => [7, 8],
                'BAJO' => [5, 6],
                'MUY BAJO' => [4],
            ],
            'VII' => [
                'MUY ALTO' => [19, 20],
                'ALTO' => [18],
                'PROMEDIO ALTO' => [16, 17],
                'PROMEDIO' => [9, 10, 11, 12, 13, 14, 15],
                'PROMEDIO BAJO' => [6, 7, 8],
                'BAJO' => [5],
                'MUY BAJO' => [4],
            ],
            'VIII' => [
                'MUY ALTO' => [17],
                'ALTO' => [15, 16],
                'PROMEDIO ALTO' => [13, 14],
                'PROMEDIO' => [8, 9, 10, 11, 12],
                'PROMEDIO BAJO' => [7],
                'BAJO' => [6],
                'MUY BAJO' => [5],
            ],
            'IX' => [
                'MUY ALTO' => [18],
                'ALTO' => [16, 17],
                'PROMEDIO ALTO' => [15],
                'PROMEDIO' => [9, 10, 11, 12, 13, 14],
                'PROMEDIO BAJO' => [8],
                'BAJO' => [6, 7],
                'MUY BAJO' => [5],
            ],
            'X' => [
                'MUY ALTO' => [22],
                'ALTO' => [20],
                'PROMEDIO ALTO' => [16, 17, 18],
                'PROMEDIO' => [12, 13, 14],
                'PROMEDIO BAJO' => [8, 9, 10],
                'BAJO' => [6],
                'MUY BAJO' => [4],
            ],
        ];

        $rangos = $tablaRangos[$serie] ?? [];
        
        foreach ($rangos as $rango => $valores) {
            if (in_array($puntaje, $valores)) {
                return $rango;
            }
        }
        
        return 'NO DEFINIDO';
    }

    /**
     * Calcula la edad mental según la tabla proporcionada
     */
    private function calcularEdadMental($puntajeTotal)
    {
        $tablaEdadMental = [
            45 => 133, 46 => 134, 47 => 135, 48 => 136, 49 => 136,
            50 => 137, 51 => 138, 52 => 139, 53 => 140, 54 => 141,
            55 => 142, 56 => 143, 57 => 144, 58 => 145, 59 => 146,
            60 => 147, 61 => 147, 62 => 148, 63 => 149, 64 => 150,
            65 => 151, 66 => 152, 67 => 153, 68 => 154, 69 => 155,
            70 => 156, 71 => 156, 72 => 157, 73 => 158, 74 => 159,
            75 => 159, 76 => 160, 77 => 161, 78 => 161, 79 => 162,
            80 => 162, 81 => 163, 82 => 164, 83 => 165, 84 => 166,
            85 => 166, 86 => 167, 87 => 168, 88 => 168, 89 => 169,
            90 => 169, 91 => 170, 92 => 171, 93 => 171, 94 => 172,
            95 => 173, 96 => 173, 97 => 174, 98 => 175, 99 => 175,
            100 => 176, 101 => 177, 102 => 177, 103 => 178, 104 => 179,
            105 => 180, 106 => 181, 107 => 182, 108 => 182, 109 => 183,
            110 => 183, 111 => 184, 112 => 185, 113 => 185, 114 => 186,
            115 => 186, 116 => 187, 117 => 188, 118 => 189, 119 => 189,
            120 => 190, 121 => 190, 122 => 191, 123 => 191, 124 => 192,
            125 => 192, 126 => 193, 127 => 193, 128 => 194, 129 => 194,
            130 => 195, 131 => 195, 132 => 196, 133 => 196, 134 => 197,
            135 => 197, 136 => 198, 137 => 198, 138 => 199, 139 => 199,
            140 => 200, 141 => 200, 142 => 201, 143 => 201, 144 => 202,
            145 => 202, 146 => 203, 147 => 203, 148 => 204, 149 => 204,
            150 => 205, 151 => 205, 152 => 206, 153 => 206, 154 => 207,
            155 => 208, 156 => 208, 157 => 209, 158 => 209, 159 => 210,
            160 => 211, 161 => 211, 162 => 212, 163 => 213, 164 => 213,
            165 => 214, 166 => 214, 167 => 215, 168 => 216, 169 => 216,
            170 => 217, 171 => 218, 172 => 219, 173 => 219, 174 => 220,
            175 => 221, 176 => 222, 177 => 223, 178 => 224, 179 => 224,
            180 => 225, 181 => 226, 182 => 226, 183 => 227, 184 => 228,
            185 => 229, 186 => 230, 187 => 230, 188 => 231, 189 => 232,
            190 => 233, 191 => 234, 192 => 235, 193 => 236, 194 => 236,
            195 => 237, 196 => 238, 197 => 239, 198 => 240, 199 => 240,
            200 => 241, 201 => 242, 202 => 243, 203 => 243, 204 => 244,
        ];

        // Encontrar el valor más cercano por debajo o igual
        $edadMental = 133; // Valor mínimo
        foreach ($tablaEdadMental as $puntaje => $em) {
            if ($puntaje <= $puntajeTotal) {
                $edadMental = $em;
            } else {
                break;
            }
        }

        return $edadMental;
    }

    /**
     * Calcula el Cociente Intelectual
     */
    private function calcularCI($edadMentalMeses, $fechaNacimiento, $fechaAplicacion)
    {
        if (!$fechaNacimiento || !$fechaAplicacion) {
            return 0;
        }

        $nacimiento = Carbon::parse($fechaNacimiento);
        $aplicacion = Carbon::parse($fechaAplicacion);
        
        $edadCronologicaMeses = $nacimiento->diffInMonths($aplicacion);
        
        // Para mayores de 16 años (192 meses) se usa constante 192
        if ($edadCronologicaMeses >= 192) {
            return round(($edadMentalMeses / 192) * 100);
        } else {
            // Para menores se usa edad cronológica real
            return $edadCronologicaMeses > 0 
                ? round(($edadMentalMeses / $edadCronologicaMeses) * 100)
                : 0;
        }
    }

    /**
     * Obtiene el diagnóstico según el CI
     */
    private function obtenerDiagnosticoCI($ci)
    {
        if ($ci >= 121) return 'SUPERIOR';
        if ($ci >= 111) return 'SUPERIOR AL TERMINO MEDIO';
        if ($ci >= 90) return 'PROMEDIO';
        if ($ci >= 80) return 'INFERIOR AL TERMINO MEDIO';
        if ($ci >= 70) return 'DEFICIENCIA MENTAL SUPERFICIAL';
        if ($ci >= 50) return 'DEFICIENCIA MENTAL MEDIA';
        return 'DEFICIENCIA MENTAL PROFUNDA';
    }

    /**
     * Obtiene la descripción completa de cada serie
     */
    private function getDescripcionSerie($serie)
    {
        $descripciones = [
            'I' => 'INFORMACIÓN: Mide la capacidad de abstraer información del medio ambiente, memoria remota y capacidad asociativa. Refleja la ambición intelectual de la persona.',
            'II' => 'JUICIO: Evalúa la capacidad de juicio para comprender y responder a situaciones prácticas. Sugiere el nivel de funcionamiento intelectual.',
            'III' => 'VOCABULARIO: Implica el manejo de símbolos verbales y la riqueza de vocabulario. Requiere atención dirigida y comprensión de conceptos.',
            'IV' => 'SÍNTESIS: Requiere conceptualizar principios mediante clasificación, organización y selección lógica. Mide la calidad de la información.',
            'V' => 'CONCENTRACIÓN: Mide habilidad para operaciones aritméticas. Refleja práctica en manejar cantidades y razonamiento de proporciones.',
            'VI' => 'ANÁLISIS: Evalúa la comprensión y sentido de frases. Puntajes altos indican cultura amplia y comprensión ágil de la lectura.',
            'VII' => 'ABSTRACCIÓN: Implica analogías basadas en áreas abstractas, buscando proporciones y semejanza. Requiere conceptualización y vocabulario.',
            'VIII' => 'PLANEACIÓN: Mide capacidad para ordenar material desestructurado utilizando detalles y clasificación lógica.',
            'IX' => 'ORGANIZACIÓN: Mide rapidez de conceptualización, clasificación, discriminación y jerarquización de conceptos.',
            'X' => 'ATENCIÓN: Mide razonamiento basado en cantidades. Requiere analizar partes de un todo para encontrar respuestas.',
        ];

        return $descripciones[$serie] ?? 'Descripción no disponible';
    }

    /**
     * Verifica si la respuesta del alumno es correcta
     */
    private function verificarRespuestaCorrecta($respuesta, $correctas)
    {
        if (!$respuesta || !$respuesta->respuesta) {
            return false;
        }

        $esDobleRespuesta = str_contains($respuesta->respuesta, ',');
        
        if ($esDobleRespuesta) {
            $respuestasAlumno = array_map('trim', explode(',', $respuesta->respuesta));
            sort($respuestasAlumno);
            sort($correctas);
            return $respuestasAlumno == $correctas;
        } else {
            return in_array($respuesta->respuesta, $correctas);
        }
    }

public function pdf(Alumno $alumno, TermanTest $intento)
{
    if ($intento->alumno_id !== $alumno->id) {
        abort(403);
    }

    // Obtener los datos del informe
    $data = $this->verInforme($alumno, $intento)->getData();
    
    // Convertir a array para la vista
    $datosVista = (array) $data;
    
    // Agregar datos para la gráfica HTML en lugar de imagen GD
    $datosVista['graficaData'] = [
        'labels' => array_keys($datosVista['resultados']),
        'puntajes' => collect($datosVista['resultados'])->pluck('puntaje')->values(),
        'maximos' => [16, 22, 30, 18, 24, 20, 20, 17, 18, 22] // Máximos por serie I-X
    ];

    // Generar PDF con los datos
    $pdf = Pdf::loadView('psico.pdf.terman', $datosVista)
        ->setPaper('A4', 'portrait');

    $nombreArchivo = 'Informe_Terman_' . $alumno->matricula . '_' . now()->format('Ymd') . '.pdf';

    return $pdf->download($nombreArchivo);
}


}
