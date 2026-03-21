<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TermanTestProfesor;
use App\Models\TermanPregunta;
use App\Models\TermanRespuestaProfesor;
use Carbon\Carbon;
use App\Models\Profesor;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ProfesorTestAsignacion;

class TermanProfesorController extends Controller
{
    /**
     * Mostrar pantalla con instrucciones
     */
    public function instrucciones($profesorId, $testAsignadoId)
    {
        $profesor = Profesor::findOrFail($profesorId);

        return view('terman.instrucciones-profesor', [
            'profesor' => $profesor,
            'testAsignadoId' => $testAsignadoId
        ]);
    }

    public function iniciar(Request $request)
    {
        $test = TermanTestProfesor::create([
            'profesor_id' => $request->profesor_id,
            'test_asignado_id' => $request->test_asignado_id,
            'nombre' => 'Test Terman',
            'descripcion' => 'Evaluación de aptitud intelectual',
            'started_at' => now(),
            'tiempo_total_minutos' => 40
        ]);

        return redirect()->route('terman.realizar.profesor', $test->id);
    }

    public function realizar($testId)
    {
        $test = TermanTestProfesor::findOrFail($testId);

        if ($test->finished_at) {
            return redirect()->route('terman.resumen.profesor', $test->id);
        }

        // ⚠️ USAMOS test_id = 10 (el banco real de preguntas)
        $preguntas = TermanPregunta::with('opciones')
            ->where('test_id', 10)
            ->orderBy('serie')
            ->orderBy('id')
            ->get()
            ->groupBy('serie');

        if ($preguntas->isEmpty()) {
            abort(404, "No hay preguntas para este test");
        }

        $inicio = Carbon::parse($test->started_at);
        $transcurrido = $inicio->diffInSeconds(now());
        $total = $test->tiempo_total_minutos * 60;
        $restante = max($total - $transcurrido, 0);

        if ($restante <= 0) {
            return redirect()->route('terman.finalizar.profesor', $test->id);
        }

        return view('terman.realizar-profesor', compact('test', 'preguntas', 'restante'));
    }

    public function guardarRespuesta(Request $request)
    {
        TermanRespuestaProfesor::updateOrCreate(
            [
                'test_id' => $request->test_id,
                'pregunta_id' => $request->pregunta_id,
                'profesor_id' => $request->profesor_id,
            ],
            [
                'respuesta' => $request->respuesta,
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function finalizar($testId)
    {
        $test = TermanTestProfesor::findOrFail($testId);

        // 1. Obtener preguntas reales del banco base
        $preguntas = TermanPregunta::where('test_id', 10)->get();

        // 2. Asegurar que todas las preguntas tengan registro de respuesta
        foreach ($preguntas as $pregunta) {
            $existe = TermanRespuestaProfesor::where('test_id', $test->id)
                ->where('profesor_id', $test->profesor_id)
                ->where('pregunta_id', $pregunta->id)
                ->exists();

            if (!$existe) {
                TermanRespuestaProfesor::create([
                    'test_id' => $test->id,
                    'profesor_id' => $test->profesor_id,
                    'pregunta_id' => $pregunta->id,
                    'respuesta' => null
                ]);
            }
        }

        // 3. Actualizar test
        $test->update([
            'finished_at' => now()
        ]);
        
        // 4. Marcar la asignación como completada
        $asignacion = ProfesorTestAsignacion::find($test->test_asignado_id);
        
        if ($asignacion) {
            $asignacion->update([
                'estado' => 'completado',
                'completado' => true,
                'puede_reintentar' => false
            ]);
        }

        // 5. Redirigir al resumen
        return redirect()->route('terman.resumen.profesor', $test->id);
    }

    public function resumen($testId)
    {
        $test = TermanTestProfesor::findOrFail($testId);
        $profesor = Profesor::findOrFail($test->profesor_id);

        $respuestas = TermanRespuestaProfesor::with('pregunta')
            ->where('terman_respuestas_profesor.test_id', $testId)
            ->join('terman_preguntas', 'terman_respuestas_profesor.pregunta_id', '=', 'terman_preguntas.id')
            ->orderBy('terman_preguntas.serie')
            ->orderBy('terman_preguntas.id')
            ->select('terman_respuestas_profesor.*')
            ->get();

        return view('terman.resumen-profesor', compact('test', 'profesor', 'respuestas'));
    }

     public function verInforme(Profesor $profesor, TermanTestProfesor $intento)
    {
        if ($intento->profesor_id !== $profesor->id) {
            abort(403);
        }

        // Obtener todas las preguntas con sus opciones
         $preguntas = TermanPregunta::with('opciones')
        ->orderByRaw("FIELD(serie, 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X')")
        ->orderBy('id')
        ->get();


        // Obtener respuestas del profesor
        $respuestas = TermanRespuestaProfesor::where('test_id', $intento->id)
            ->where('profesor_id', $profesor->id)
            ->get()
            ->keyBy('pregunta_id');

         // Definir el orden correcto de las series
        $ordenSeries = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];

         // Procesar cada serie en el orden correcto
    $resultados = [];
    $puntajeTotal = 0;

         // Agrupar preguntas por serie
    $preguntasPorSerie = $preguntas->groupBy('serie');
    
    foreach ($ordenSeries as $serie) {
        $preguntasSerie = $preguntasPorSerie->get($serie, collect());
        
        if ($preguntasSerie->isEmpty()) {
            continue;
        }
        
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
                    $respuestasProfesor = array_map('trim', explode(',', $respuesta->respuesta));
                    sort($respuestasProfesor);
                    
                    if ($respuestasProfesor == $correctas) {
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

        // Calcular edad mental (para adultos se usa tabla completa)
        $edadMental = $this->calcularEdadMental($puntajeTotal);
        
        // Calcular CI para adultos (mayores de 16 años siempre)
        $ci = $this->calcularCIAdulto($edadMental);
        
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
                'numero' => $index + 1,
                'serie' => $pregunta->serie,
                'texto' => $pregunta->texto,
                'respuesta' => $respuesta?->respuesta ?? 'Sin contestar',
                'correcta' => implode(', ', $correctas),
                'es_correcta' => $this->verificarRespuestaCorrecta($respuesta, $correctas),
            ];
        });

        return view('psicoprofe.resultados.terman', compact(
            'profesor',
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
        // Definir puntos de corte por serie para adultos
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
     * Calcula la edad mental según la tabla completa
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
     * Calcula el CI para adultos (mayores de 16 años)
     */
    private function calcularCIAdulto($edadMentalMeses)
    {
        // Para adultos se usa constante 192 meses (16 años)
        return round(($edadMentalMeses / 192) * 100);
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
     * Verifica si la respuesta del profesor es correcta
     */
    private function verificarRespuestaCorrecta($respuesta, $correctas)
    {
        if (!$respuesta || !$respuesta->respuesta) {
            return false;
        }

        $esDobleRespuesta = str_contains($respuesta->respuesta, ',');
        
        if ($esDobleRespuesta) {
            $respuestasProfesor = array_map('trim', explode(',', $respuesta->respuesta));
            sort($respuestasProfesor);
            sort($correctas);
            return $respuestasProfesor == $correctas;
        } else {
            return in_array($respuesta->respuesta, $correctas);
        }
    }

public function pdf(Profesor $profesor, TermanTestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    // Obtener todas las preguntas con sus opciones (para mantener orden correcto)
    $preguntas = TermanPregunta::with('opciones')
        ->orderByRaw("FIELD(serie, 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X')")
        ->orderBy('id')
        ->get();

    // Obtener respuestas del profesor
    $respuestas = TermanRespuestaProfesor::where('test_id', $intento->id)
        ->where('profesor_id', $profesor->id)
        ->get()
        ->keyBy('pregunta_id');

    // Definir el orden correcto de las series
    $ordenSeries = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
    
    // Procesar cada serie en el orden correcto
    $resultados = [];
    $puntajeTotal = 0;
    
    // Agrupar preguntas por serie
    $preguntasPorSerie = $preguntas->groupBy('serie');
    
    foreach ($ordenSeries as $serie) {
        $preguntasSerie = $preguntasPorSerie->get($serie, collect());
        
        if ($preguntasSerie->isEmpty()) {
            continue;
        }
        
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

            // Verificar si es una pregunta de doble respuesta
            $esDobleRespuesta = str_contains($respuesta->respuesta, ',');
            
            if ($esDobleRespuesta) {
                $respuestasProfesor = array_map('trim', explode(',', $respuesta->respuesta));
                sort($respuestasProfesor);
                
                if ($respuestasProfesor == $correctas) {
                    $aciertos++;
                } else {
                    if (in_array($serie, ['III', 'VI', 'VIII'])) {
                        $errores++;
                    }
                }
            } else {
                if (in_array($respuesta->respuesta, $correctas)) {
                    $aciertos++;
                } else {
                    if (in_array($serie, ['III', 'VI', 'VIII'])) {
                        $errores++;
                    }
                }
            }
        }

        // Calcular puntaje según reglas específicas
       $puntajeSerie = $this->calcularPuntajeSerie($serie, $aciertos, $errores, $totalPreguntasSerie);
        
        // Obtener interpretación
        $interpretacion = $puntajeSerie >= ($totalPreguntasSerie / 2) ? 'ALTA' : 'BAJA';
        
        // Obtener rango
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

    // Calcular edad mental (usando tabla completa)
    $edadMental = $this->calcularEdadMental($puntajeTotal);
    
    // Calcular CI para adultos
    $ci = round(($edadMental / 192) * 100);
    
    // Obtener diagnóstico por CI
    $diagnosticoCI = $this->obtenerDiagnosticoCI($ci);

    // Preparar detalle de preguntas con orden correcto
    $detallePreguntas = $preguntas->map(function ($pregunta, $index) use ($respuestas) {
        $respuesta = $respuestas[$pregunta->id] ?? null;
        $correctas = $pregunta->opciones
            ->where('es_correcta', 1)
            ->pluck('letra')
            ->toArray();
        
        return [
            'numero' => $index + 1,
            'serie' => $pregunta->serie,
            'texto' => $pregunta->texto,
            'respuesta' => $respuesta?->respuesta ?? 'Sin contestar',
            'correcta' => implode(', ', $correctas),
            'es_correcta' => $this->verificarRespuestaCorrecta($respuesta, $correctas),
        ];
    });

    // Generar gráfica si existe el método
    $graficaPath = null;
    if (method_exists($this, 'generarGraficaTermanProfesor')) {
        $graficaPath = $this->generarGraficaTermanProfesor($resultados, $intento->id);
    }

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('psicoprofe.pdf.terman', [
        'profesor'       => $profesor,
        'intento'        => $intento,
        'resultados'     => $resultados,
        'puntajeTotal'   => $puntajeTotal,
        'edadMental'     => $edadMental,
        'ci'             => $ci,
        'diagnosticoCI'  => $diagnosticoCI,
        'detallePreguntas' => $detallePreguntas,
        'graficaPath'    => $graficaPath,
    ])->setPaper('A4', 'portrait');

    $nombreArchivo = 'Informe_Terman_Profesor_' . $profesor->numero_empleado . '_' . now()->format('Ymd_His') . '.pdf';

    return $pdf->download($nombreArchivo);
}

/**
 * Genera gráfica para el PDF
 */
private function generarGraficaTermanProfesor($resultados, $intentoId)
{
    if (!extension_loaded('gd')) {
        return null;
    }

    $width = 700;
    $height = 350;

    $image = imagecreate($width, $height);

    // Colores
    $white = imagecolorallocate($image, 255, 255, 255);
    $black = imagecolorallocate($image, 0, 0, 0);
    $purple = imagecolorallocate($image, 147, 51, 234);
    $red = imagecolorallocate($image, 255, 99, 132);
    $gray = imagecolorallocate($image, 200, 200, 200);

    imagefill($image, 0, 0, $white);

    // Máximos por serie
    $maximosPorSerie = [
        'I' => 16, 'II' => 22, 'III' => 30, 'IV' => 18, 'V' => 24,
        'VI' => 20, 'VII' => 20, 'VIII' => 17, 'IX' => 18, 'X' => 22
    ];

    $margin = 50;
    $graphHeight = $height - 100;
    $barWidth = 30;
    $gap = 15;
    $x = $margin;

    // Dibujar líneas de fondo
    for ($i = 0; $i <= 5; $i++) {
        $y = $height - $margin - ($i * $graphHeight / 5);
        imageline($image, $margin, $y, $width - $margin, $y, $gray);
    }

    foreach ($resultados as $serie => $data) {
        $puntaje = $data['puntaje'];
        $maximo = $maximosPorSerie[$serie] ?? 30;
        
        $barHeight = ($puntaje / $maximo) * $graphHeight;

        // Barra del puntaje obtenido
        imagefilledrectangle(
            $image,
            $x,
            $height - $margin - $barHeight,
            $x + $barWidth,
            $height - $margin,
            $purple
        );

        // Línea del puntaje máximo
        imageline(
            $image,
            $x,
            $height - $margin - $graphHeight,
            $x + $barWidth,
            $height - $margin - $graphHeight,
            $red
        );

        // Puntaje obtenido
        imagestring(
            $image,
            2,
            $x + 5,
            $height - $margin - $barHeight - 15,
            $puntaje,
            $black
        );

        // Serie
        imagestring(
            $image,
            2,
            $x + 8,
            $height - 25,
            $serie,
            $black
        );

        $x += $barWidth + $gap;
    }

    // Leyenda
    imagestring($image, 2, $margin, 20, "Puntaje obtenido", $purple);
    imagestring($image, 2, $margin + 150, 20, "Puntaje máximo", $red);

    // Guardar imagen
    $path = storage_path("app/public/charts/terman_profesor_{$intentoId}.png");

    if (!file_exists(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }

    imagepng($image, $path);
    imagedestroy($image);

    return $path;
}
}