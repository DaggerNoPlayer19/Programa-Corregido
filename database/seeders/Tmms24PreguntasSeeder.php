<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tmms24Pregunta;

class Tmms24PreguntasSeeder extends Seeder
{
    public function run()
    {
        $preguntas = [
            "Presto mucha atención a los sentimientos.",
            "Normalmente me preocupo mucho por lo que siento.",
            "Normalmente dedico tiempo a pensar en mis emociones.",
            "Pienso que merece la pena prestar atención a mis emociones y estado de ánimo.",
            "Dejo que mis sentimientos afecten a mis pensamientos.",
            "Pienso en mi estado de ánimo constantemente.",
            "A menudo pienso en mis sentimientos.",
            "Presto mucha atención a cómo me siento.",
            "Tengo claros mis sentimientos.",
            "Frecuentemente puedo definir mis sentimientos.",
            "Casi siempre sé cómo me siento.",
            "Normalmente conozco mis sentimientos sobre las personas.",
            "A menudo me doy cuenta de mis sentimientos en diferentes situaciones.",
            "Siempre puedo decir cómo me siento.",
            "A veces puedo decir cuáles son mis emociones.",
            "Puedo llegar a comprender mis sentimientos.",
            "Aunque a veces me siento triste, suelo tener una visión optimista.",
            "Aunque me sienta mal, procuro pensar en cosas agradables.",
            "Cuando estoy triste, pienso en todos los placeres de la vida.",
            "Intento tener pensamientos positivos aunque me sienta mal.",
            "Si doy demasiadas vueltas a las cosas, complicándolas, trato de calmarme.",
            "Me preocupo por tener un buen estado de ánimo.",
            "Tengo mucha energía cuando me siento feliz.",
            "Cuando estoy enfadado intento cambiar mi estado de ánimo."
        ];

        foreach ($preguntas as $i => $texto) {
            Tmms24Pregunta::updateOrCreate(
                ['numero' => $i + 1],
                ['texto' => $texto]
            );
        }
    }
}
