<?php

namespace App\Services;

class BigFiveEvaluator
{
    public static function evaluar($respuestas)
    {
        /*
        $respuestas debe venir así:
        [
            1 => 5,
            2 => 3,
            3 => 4,
            ...
        ]
        */

        $invertidas = [6,7,8,9,10,15,16,19,20,24];

        $grupos = [
            1 => [1, 6, 11, 16, 21],
            2 => [2, 7, 12, 17, 22],
            3 => [3, 8, 13, 18, 23],
            4 => [4, 9, 14, 19, 24],
            5 => [5, 10, 15, 20, 25],
        ];

        $resultados = [];

        foreach ($grupos as $grupo => $preguntas) {
            $puntaje = 0;

            foreach ($preguntas as $numPregunta) {
                $valor = $respuestas[$numPregunta] ?? null;

                if ($valor === null) {
                    continue; // sin responder → no suma
                }

                // aplicar inversión
                if (in_array($numPregunta, $invertidas)) {
                    $valor = 6 - $valor;
                }

                $puntaje += $valor;
            }

            $resultados[$grupo] = [
                'puntaje' => $puntaje,
                'nivel'   => self::nivel($puntaje),
                'interpretacion' => self::interpretacion($grupo, $puntaje),
            ];
        }

        return $resultados;
    }

    private static function nivel($puntaje)
    {
        if ($puntaje <= 11) return 'Bajo';
        if ($puntaje <= 18) return 'Medio';
        return 'Alto';
    }

    private static function interpretacion($grupo, $puntaje)
    {
        $nivel = self::nivel($puntaje);

        $textos = [
            1 => [
                'Bajo' => 'Tiende a ser reservado y prefiere actividades individuales.',
                'Medio' => 'Muestra equilibrio entre sociabilidad y reserva.',
                'Alto' => 'Es enérgico, sociable y busca interacción constante.',
            ],
            2 => [
                'Bajo' => 'Puede mostrarse crítico o directo en el trato.',
                'Medio' => 'Mantiene relaciones interpersonales adecuadas.',
                'Alto' => 'Es empático, cooperativo y considerado.',
            ],
            3 => [
                'Bajo' => 'Puede tener dificultades para organizarse.',
                'Medio' => 'Muestra responsabilidad moderada.',
                'Alto' => 'Es disciplinado, organizado y confiable.',
            ],
            4 => [
                'Bajo' => 'Puede presentar inestabilidad emocional.',
                'Medio' => 'Maneja adecuadamente sus emociones.',
                'Alto' => 'Es emocionalmente estable y seguro.',
            ],
            5 => [
                'Bajo' => 'Prefiere lo conocido y estructurado.',
                'Medio' => 'Tiene apertura moderada al cambio.',
                'Alto' => 'Es creativo, curioso y adaptable.',
            ],
        ];

        return $textos[$grupo][$nivel];
    }
}
