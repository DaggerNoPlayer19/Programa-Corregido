<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BigFivePreguntasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $preguntas = [
            "Soy el alma de la fiesta.",
            "Me solidarizo con los sentimientos de los demás.",
            "Hago las tareas de inmediato.",
            "Tengo frecuentes cambios de humor.",
            "Tengo la imaginación vívida.",
            "No hablo demasiado.",
            "No me intereso en los problemas de los demás.",
            "Con frecuencia olvido colocar las cosas de vuelta a donde pertenecen.",
            "La mayor parte del tiempo estoy relajado(a).",
            "No estoy interesado(a) en las ideas abstractas.",
            "Hablo con muchas personas distintas en las fiestas.",
            "Siento las emociones de los demás.",
            "Me gusta el orden.",
            "Me enojo con facilidad.",
            "Tengo dificultad para entender las ideas abstractas.",
            "Me mantengo en segundo plano.",
            "En realidad no estoy interesado(a) en los demás.",
            "Hago un desorden con las cosas.",
            "Rara vez me siento triste.",
            "No tengo una buena imaginación.",
            "No me importa ser el centro de atención.",
            "Hago que las personas se sientan cómodas.",
            "Presto atención a los detalles.",
            "Con facilidad me molesto.",
            "Estoy lleno(a) de ideas."
        ];

        foreach ($preguntas as $texto) {
            DB::table('bigfive_preguntas')->insert([
                'enunciado'   => $texto,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
