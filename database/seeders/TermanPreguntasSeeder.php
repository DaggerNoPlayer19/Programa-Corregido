<?php

namespace Database\Seeders;

use App\Models\TermanOpcion;
use Illuminate\Database\Seeder;
use App\Models\TermanTest;
use App\Models\TermanPregunta;
use App\Models\TermanRespuesta;

class TermanPreguntasSeeder extends Seeder
{
    public function run()
    {
        // Crear el test
        $test = TermanTest::create([
            'nombre' => 'CUESTIONARIO DE INTELIGENCIA TERMAN-MERRIL',
            'descripcion' => 'Cuestionario psicométrico dividido en 10 series.',
            'duracion_minutos' => 40
        ]);

        /*
        ============================================================
        SERIE I - Preguntas de opción múltiple
        ============================================================
        */
        $preguntasSerie1 = [
            [
                'texto' => 'La gasolina se extrae de',
                'tipo' => 'multiple_choice',
                'opciones' => [
                    ['letra'=>'a','opcion'=>'Granos','correcta'=>false],
                    ['letra'=>'b','opcion'=>'Petróleo','correcta'=>true],
                    ['letra'=>'c','opcion'=>'Trementina','correcta'=>false],
                    ['letra'=>'d','opcion'=>'Semilla','correcta'=>false],
                ]
            ],
            [
                'texto' => 'Una tonelada tiene:',
                'tipo' => 'multiple_choice',
                'opciones' => [
                    ['letra'=>'a','opcion'=>'1000 Kg','correcta'=>true],
                    ['letra'=>'b','opcion'=>'2000 Kg','correcta'=>false],
                    ['letra'=>'c','opcion'=>'3000 Kg','correcta'=>false],
                    ['letra'=>'d','opcion'=>'4000 Kg','correcta'=>false],
                ]
            ],
            [
    'texto' => 'La mayoría de nuestras exportaciones salen por:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Mazatlán','correcta'=>false],
        ['letra'=>'b','opcion'=>'Acapulco','correcta'=>false],
        ['letra'=>'c','opcion'=>'Progreso','correcta'=>false],
        ['letra'=>'d','opcion'=>'Veracruz','correcta'=>true],
    ]
],
[
    'texto' => 'El nervio óptico sirve para:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Ver','correcta'=>true],
        ['letra'=>'b','opcion'=>'Oír','correcta'=>false],
        ['letra'=>'c','opcion'=>'Probar','correcta'=>false],
        ['letra'=>'d','opcion'=>'Sentir','correcta'=>false],
    ]
],
[
    'texto' => 'El café es una especie de:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Corteza','correcta'=>false],
        ['letra'=>'b','opcion'=>'Fruto','correcta'=>true],
        ['letra'=>'c','opcion'=>'Hojas','correcta'=>false],
        ['letra'=>'d','opcion'=>'Raíz','correcta'=>false],
    ]
],
[
    'texto' => 'El jamón es carne de:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Carnero','correcta'=>false],
        ['letra'=>'b','opcion'=>'Vaca','correcta'=>false],
        ['letra'=>'c','opcion'=>'Gallina','correcta'=>false],
        ['letra'=>'d','opcion'=>'Cerdo','correcta'=>true],
    ]
],
[
    'texto' => 'La laringe está en:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Abdomen','correcta'=>false],
        ['letra'=>'b','opcion'=>'Cabeza','correcta'=>false],
        ['letra'=>'c','opcion'=>'Garganta','correcta'=>true],
        ['letra'=>'d','opcion'=>'Espalda','correcta'=>false],
    ]
],
[
    'texto' => 'La guillotina causa:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Muerte','correcta'=>true],
        ['letra'=>'b','opcion'=>'Enfermedad','correcta'=>false],
        ['letra'=>'c','opcion'=>'Fiebre','correcta'=>false],
        ['letra'=>'d','opcion'=>'Malestar','correcta'=>false],
    ]
],
[
    'texto' => 'La grúa se usa para:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Perforar','correcta'=>false],
        ['letra'=>'b','opcion'=>'Cortar','correcta'=>false],
        ['letra'=>'c','opcion'=>'Levantar','correcta'=>true],
        ['letra'=>'d','opcion'=>'Exprimir','correcta'=>false],
    ]
],
[
    'texto' => 'Una figura de seis lados se llama:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Pentágono','correcta'=>false],
        ['letra'=>'b','opcion'=>'Paralelogramo','correcta'=>false],
        ['letra'=>'c','opcion'=>'Hexágono','correcta'=>true],
        ['letra'=>'d','opcion'=>'Trapecio','correcta'=>false],
    ]
],
[
    'texto' => 'El kilowatt mide:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Lluvia','correcta'=>false],
        ['letra'=>'b','opcion'=>'Viento','correcta'=>false],
        ['letra'=>'c','opcion'=>'Electricidad','correcta'=>true],
        ['letra'=>'d','opcion'=>'Presión','correcta'=>false],
    ]
],
[
    'texto' => 'La pauta se usa en:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Agricultura','correcta'=>false],
        ['letra'=>'b','opcion'=>'Música','correcta'=>true],
        ['letra'=>'c','opcion'=>'Fotografía','correcta'=>false],
        ['letra'=>'d','opcion'=>'Escenografía','correcta'=>false],
    ]
],
[
    'texto' => 'Las esmeraldas son:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Azules','correcta'=>false],
        ['letra'=>'b','opcion'=>'Verdes','correcta'=>true],
        ['letra'=>'c','opcion'=>'Rojas','correcta'=>false],
        ['letra'=>'d','opcion'=>'Amarillas','correcta'=>false],
    ]
],
[
    'texto' => 'El metro es aproximadamente igual a:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Pie','correcta'=>false],
        ['letra'=>'b','opcion'=>'Pulgada','correcta'=>false],
        ['letra'=>'c','opcion'=>'Yarda','correcta'=>true],
        ['letra'=>'d','opcion'=>'Milla','correcta'=>false],
    ]
],
[
    'texto' => 'Las esponjas se obtienen de:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Animales','correcta'=>true],
        ['letra'=>'b','opcion'=>'Hierbas','correcta'=>false],
        ['letra'=>'c','opcion'=>'Bosques','correcta'=>false],
        ['letra'=>'d','opcion'=>'Minas','correcta'=>false],
    ]
],
[
    'texto' => 'Fraude es un término usado en:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Medicina','correcta'=>false],
        ['letra'=>'b','opcion'=>'Teología','correcta'=>false],
        ['letra'=>'c','opcion'=>'Leyes','correcta'=>true],
        ['letra'=>'d','opcion'=>'Pedagogía','correcta'=>false],
    ]
    ],
];
        // Guardar preguntas y opciones
        foreach ($preguntasSerie1 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'I',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                     ]);
            }
        }

        /*
        ============================================================
        SERIE II - Completar (multiple_choice)
        ============================================================
        */
        // Usa el mismo patrón, con las preguntas que me diste de completar
        $preguntasSerie2 = [
        [
    'texto' => 'Si la Tierra estuviera más cerca del Sol:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Las estrellas desaparecerían','correcta'=>false],
        ['letra'=>'b','opcion'=>'Los meses serían más largos','correcta'=>false],
        ['letra'=>'c','opcion'=>'La Tierra estaría más caliente','correcta'=>true],
    ]
    ],
[
    'texto' => 'Los rayos de una rueda están frecuentemente hechos de nogal porque:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'El nogal es fuerte','correcta'=>false],
        ['letra'=>'b','opcion'=>'Se corta fácilmente','correcta'=>false],
        ['letra'=>'c','opcion'=>'Coge bien la pintura','correcta'=>true],
    ]
],
[
    'texto' => 'Un tren se detiene con más dificultad que un automóvil porque:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Tiene más ruedas','correcta'=>false],
        ['letra'=>'b','opcion'=>'Es más pesado','correcta'=>false],
        ['letra'=>'c','opcion'=>'Sus frenos no son buenos','correcta'=>true],
    ]
],
[
    'texto' => 'El dicho “A golpecitos se derriba un roble” quiere decir:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Que los robles son débiles','correcta'=>false],
        ['letra'=>'b','opcion'=>'Que son mejores los golpes pequeños','correcta'=>false],
        ['letra'=>'c','opcion'=>'Que el esfuerzo constante logra resultados sorprendentes','correcta'=>true],
    ]
],
[
    'texto' => 'El dicho “Una olla vigilada nunca hierve” quiere decir:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Que no debemos vigilarla cuando está en el fuego','correcta'=>false],
        ['letra'=>'b','opcion'=>'Que tarda en hervir','correcta'=>false],
        ['letra'=>'c','opcion'=>'Que el tiempo se alarga cuando esperamos algo','correcta'=>true],
    ]
],
[
    'texto' => 'El dicho “Siembra pasto mientras haya sol” quiere decir:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Que el pasto se siembra en verano','correcta'=>false],
        ['letra'=>'b','opcion'=>'Que debemos aprovechar nuestras oportunidades','correcta'=>false],
        ['letra'=>'c','opcion'=>'Que el pasto no debe cortarse en la noche','correcta'=>true],
    ]
],
[
    'texto' => 'El dicho “Zapatero a tus zapatos” quiere decir:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Que un zapatero no debe abandonar sus zapatos','correcta'=>false],
        ['letra'=>'b','opcion'=>'Que los zapateros no deben estar ociosos','correcta'=>false],
        ['letra'=>'c','opcion'=>'Que debemos trabajar en lo que podamos hacer mejor','correcta'=>true],
    ]
],
[
    'texto' => 'El dicho “La cuña para que apriete tiene que ser del mismo palo” quiere decir:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Que el palo sirve para apretar','correcta'=>false],
        ['letra'=>'b','opcion'=>'Que las cuñas siempre son de manera','correcta'=>false],
        ['letra'=>'c','opcion'=>'Nos exigen más las personas que nos conocen','correcta'=>true],
    ]
],
[
    'texto' => 'Un acorazado de acero flota porque:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'La máquina lo hace flotar','correcta'=>false],
        ['letra'=>'b','opcion'=>'Porque tiene grandes espacios huecos','correcta'=>false],
        ['letra'=>'c','opcion'=>'Contiene algo de madera','correcta'=>true],
    ]
],
[
    'texto' => 'Las plumas de las alas ayudan al pájaro a volar porque:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Las alas ofrecen una amplia superficie ligera','correcta'=>false],
        ['letra'=>'b','opcion'=>'Mantiene el aire fuera del cuerpo','correcta'=>false],
        ['letra'=>'c','opcion'=>'Disminuyen su peso','correcta'=>true],
    ]
],
[
    'texto' => 'El dicho “Una golondrina no hace verano” quiere decir:',
    'tipo' => 'multiple_choice',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Que las golondrinas regresan','correcta'=>false],
        ['letra'=>'b','opcion'=>'Que un simple dato no es suficiente','correcta'=>false],
        ['letra'=>'c','opcion'=>'Que los pájaros se agregan a nuestros placeres del verano','correcta'=>true],
    ]
    ],
];
        // Guardar preguntas y opciones
        foreach ($preguntasSerie2 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'II',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
/*
        ============================================================
        SERIE III - Igual / Opuesto (same_opposite)
        ============================================================
        */
        $preguntasSerie3 = [
[
    'texto' => 'salado – dulce',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'alegrarse – regocijarse',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'mayor – menor',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'sentarse – pararse',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'desperdiciar – aprovechar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'conceder – negar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'tónico – estimulante',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'rebajar – denigrar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'prohibir – permitir',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'osado – audaz',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'arrebatado – prudente',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'obtuso – agudo',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'inepto – experto',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'esquivar – huir',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'rebelarse – someterse',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'monotonía – variedad',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'confrontar – consolar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'expeler – retener',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'dócil – sumiso',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'transitorio – permanente',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'seguridad – riesgo',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'aprobar – objetar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'expeler – arrojar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'engaño – impostura',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'mitigar – apaciguar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'incitar – aplacar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>true],
    ]
],
[
    'texto' => 'reverencia – veneración',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'sobriedad – frugalidad',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>true],
        ['letra'=>'o','opcion'=>'Opuesto','correcta'=>false],
    ]
],
[
    'texto' => 'aumentar – menguar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Igual','correcta'=>true],
    ]
    ],
    [
'texto' => 'isitar – instigar',
    'tipo' => 'same_opposite',
    'opciones' => [
        ['letra'=>'i','opcion'=>'Igual','correcta'=>false],
        ['letra'=>'o','opcion'=>'Igual','correcta'=>true],
    ]
    ],
 ];
        // Guardar preguntas y opciones
        foreach ($preguntasSerie3 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'III',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }

        // Cada pregunta se guarda con tipo "same_opposite"
        // Opciones: Igual (i), Opuesto (o)

        /*
        ============================================================
        SERIE IV - Dos respuestas correctas (multiple_two_correct)
        ============================================================
        */
        $preguntasSerie4 = [
        [
    'texto' => 'Un CÍRCULO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Altura','correcta'=>false],
        ['letra'=>'b','opcion'=>'Circunferencia','correcta'=>true],
        ['letra'=>'c','opcion'=>'Latitud','correcta'=>false],
        ['letra'=>'d','opcion'=>'Longitud','correcta'=>false],
        ['letra'=>'e','opcion'=>'Radio','correcta'=>true],
    ]
],
[
    'texto' => 'Un PÁJARO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Huesos','correcta'=>true],
        ['letra'=>'b','opcion'=>'Huevos','correcta'=>false],
        ['letra'=>'c','opcion'=>'Pico','correcta'=>true],
        ['letra'=>'d','opcion'=>'Nido','correcta'=>false],
        ['letra'=>'e','opcion'=>'Canto','correcta'=>false],
    ]
],
[
    'texto' => 'La MÚSICA tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Oyente','correcta'=>false],
        ['letra'=>'b','opcion'=>'Piano','correcta'=>false],
        ['letra'=>'c','opcion'=>'Ritmo','correcta'=>true],
        ['letra'=>'d','opcion'=>'Sonido','correcta'=>true],
        ['letra'=>'e','opcion'=>'Violín','correcta'=>false],
    ]
],
[
    'texto' => 'Un BANQUETE tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Alimentos','correcta'=>true],
        ['letra'=>'b','opcion'=>'Música','correcta'=>false],
        ['letra'=>'c','opcion'=>'Personas','correcta'=>true],
        ['letra'=>'d','opcion'=>'Discursos','correcta'=>false],
        ['letra'=>'e','opcion'=>'Anfitrión','correcta'=>false],
    ]
],
[
    'texto' => 'Un CABALLO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Arnés','correcta'=>false],
        ['letra'=>'b','opcion'=>'Casco','correcta'=>true],
        ['letra'=>'c','opcion'=>'Herradura','correcta'=>false],
        ['letra'=>'d','opcion'=>'Establo','correcta'=>false],
        ['letra'=>'e','opcion'=>'Cola','correcta'=>true],
    ]
],
[
    'texto' => 'Un JUEGO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Cartas','correcta'=>false],
        ['letra'=>'b','opcion'=>'Multas','correcta'=>false],
        ['letra'=>'c','opcion'=>'Jugadores','correcta'=>true],
        ['letra'=>'d','opcion'=>'Castigos','correcta'=>false],
        ['letra'=>'e','opcion'=>'Reglas','correcta'=>true],
    ]
],
[
    'texto' => 'Un OBJETO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Calor','correcta'=>false],
        ['letra'=>'b','opcion'=>'Tamaño','correcta'=>true],
        ['letra'=>'c','opcion'=>'Sabor','correcta'=>false],
        ['letra'=>'d','opcion'=>'Valor','correcta'=>false],
        ['letra'=>'e','opcion'=>'Peso','correcta'=>true],
    ]
],
[
    'texto' => 'Una CONVERSACIÓN tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Acuerdos','correcta'=>false],
        ['letra'=>'b','opcion'=>'Personas','correcta'=>true],
        ['letra'=>'c','opcion'=>'Preguntas','correcta'=>false],
        ['letra'=>'d','opcion'=>'Ingenio','correcta'=>false],
        ['letra'=>'e','opcion'=>'Palabras','correcta'=>true],
    ]
],
[
    'texto' => 'Una DEUDA tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Acreedor','correcta'=>true],
        ['letra'=>'b','opcion'=>'Deudor','correcta'=>true],
        ['letra'=>'c','opcion'=>'Interés','correcta'=>false],
        ['letra'=>'d','opcion'=>'Hipoteca','correcta'=>false],
        ['letra'=>'e','opcion'=>'Pago','correcta'=>false],
    ]
],
[
    'texto' => 'Un CIUDADANO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'País','correcta'=>true],
        ['letra'=>'b','opcion'=>'Ocupación','correcta'=>false],
        ['letra'=>'c','opcion'=>'Derechos','correcta'=>true],
        ['letra'=>'d','opcion'=>'Propiedad','correcta'=>false],
        ['letra'=>'e','opcion'=>'Voto','correcta'=>false],
    ]
],
[
    'texto' => 'Un MUSEO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Animales','correcta'=>false],
        ['letra'=>'b','opcion'=>'Orden','correcta'=>true],
        ['letra'=>'c','opcion'=>'Colecciones','correcta'=>true],
        ['letra'=>'d','opcion'=>'Minerales','correcta'=>false],
        ['letra'=>'e','opcion'=>'Visitantes','correcta'=>false],
    ]
],
[
    'texto' => 'Un COMPROMISO implica siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Obligación','correcta'=>true],
        ['letra'=>'b','opcion'=>'Acuerdo','correcta'=>true],
        ['letra'=>'c','opcion'=>'Amistad','correcta'=>false],
        ['letra'=>'d','opcion'=>'Respeto','correcta'=>false],
        ['letra'=>'e','opcion'=>'Satisfacción','correcta'=>false],
    ]
],
[
    'texto' => 'Un BOSQUE tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Animales','correcta'=>false],
        ['letra'=>'b','opcion'=>'Flores','correcta'=>false],
        ['letra'=>'c','opcion'=>'Sombras','correcta'=>false],
        ['letra'=>'d','opcion'=>'Maleza','correcta'=>false],
        ['letra'=>'e','opcion'=>'Árboles','correcta'=>true],
    ]
],
[
    'texto' => 'Los OBSTÁCULOS tienen siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Dificultad','correcta'=>true],
        ['letra'=>'b','opcion'=>'Desaliento','correcta'=>false],
        ['letra'=>'c','opcion'=>'Fracaso','correcta'=>false],
        ['letra'=>'d','opcion'=>'Impedimento','correcta'=>true],
        ['letra'=>'e','opcion'=>'Estímulo','correcta'=>false],
    ]
],
[
    'texto' => 'El ABORRECIMIENTO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Aversión','correcta'=>true],
        ['letra'=>'b','opcion'=>'Desagrado','correcta'=>true],
        ['letra'=>'c','opcion'=>'Temor','correcta'=>false],
        ['letra'=>'d','opcion'=>'Ira','correcta'=>false],
        ['letra'=>'e','opcion'=>'Timidez','correcta'=>false],
    ]
],
[
    'texto' => 'Una REVISTA tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Anuncios','correcta'=>false],
        ['letra'=>'b','opcion'=>'Papel','correcta'=>true],
        ['letra'=>'c','opcion'=>'Fotografías','correcta'=>false],
        ['letra'=>'d','opcion'=>'Grabados','correcta'=>false],
        ['letra'=>'e','opcion'=>'Impresión','correcta'=>true],
    ]
],
[
    'texto' => 'La CONTROVERSIA implica siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Argumentos','correcta'=>true],
        ['letra'=>'b','opcion'=>'Desacuerdos','correcta'=>true],
        ['letra'=>'c','opcion'=>'Aversión','correcta'=>false],
        ['letra'=>'d','opcion'=>'Gritos','correcta'=>false],
        ['letra'=>'e','opcion'=>'Derrota','correcta'=>false],
    ]
],
[
    'texto' => 'Un BARCO tiene siempre:',
    'tipo' => 'multiple_two_correct',
    'opciones' => [
        ['letra'=>'a','opcion'=>'maquinaria','correcta'=>false],
        ['letra'=>'b','opcion'=>'cañones','correcta'=>false],
        ['letra'=>'c','opcion'=>'quilla','correcta'=>false],
        ['letra'=>'d','opcion'=>'timón','correcta'=>true],
        ['letra'=>'e','opcion'=>'velas','correcta'=>true],
    ]
],
];
    
        // Guardar preguntas y opciones
        foreach ($preguntasSerie4 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'IV',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
        // Aquí cada pregunta tiene dos opciones correctas

        /*
        ============================================================
        SERIE V - Operaciones matemáticas (operation)
        ============================================================
        */
        $preguntasSerie5 = [
        [
    'texto' => 'A 2 por 5 pesos ¿Cuántos lápices pueden comprarse con 50 pesos?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'10','correcta'=>false],
        ['letra'=>'b','opcion'=>'20','correcta'=>true],
        ['letra'=>'c','opcion'=>'40','correcta'=>false],
        ['letra'=>'d','opcion'=>'50','correcta'=>false],
    ]
],
[
    'texto' => '¿Cuántas horas tardaría un automóvil en recorrer 660 kilómetros a la velocidad de 60 kilómetros por hora?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'9','correcta'=>false],
        ['letra'=>'b','opcion'=>'11','correcta'=>true],
        ['letra'=>'c','opcion'=>'12','correcta'=>false],
        ['letra'=>'d','opcion'=>'15','correcta'=>false],
    ]
],
[
    'texto' => 'Si un hombre gana $200.00 diarios y gasta $140.00 ¿Cuántos días tardará en ahorrar $3,000.00?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'25','correcta'=>false],
        ['letra'=>'b','opcion'=>'30','correcta'=>false],
        ['letra'=>'c','opcion'=>'50','correcta'=>true],
        ['letra'=>'d','opcion'=>'60','correcta'=>false],
    ]
],
[
    'texto' => 'Si dos pasteles cuestan $600 ¿Cuántos pesos cuesta la sexta parte de un pastel?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'50','correcta'=>true],
        ['letra'=>'b','opcion'=>'60','correcta'=>false],
        ['letra'=>'c','opcion'=>'75','correcta'=>false],
        ['letra'=>'d','opcion'=>'100','correcta'=>false],
    ]
],
[
    'texto' => '¿Cuántas veces más es 2 x 3 x 4 x 6, que 3 x 4?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'6','correcta'=>false],
        ['letra'=>'b','opcion'=>'8','correcta'=>false],
        ['letra'=>'c','opcion'=>'10','correcta'=>false],
        ['letra'=>'d','opcion'=>'12','correcta'=>true],
    ]
],
[
    'texto' => '¿Cuánto es el 15% de $120.00?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'15','correcta'=>false],
        ['letra'=>'b','opcion'=>'18','correcta'=>true],
        ['letra'=>'c','opcion'=>'20','correcta'=>false],
        ['letra'=>'d','opcion'=>'25','correcta'=>false],
    ]
],
[
    'texto' => 'El cuatro por ciento de $1,000.00 es igual al ocho por ciento ¿de qué cantidad?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'400','correcta'=>false],
        ['letra'=>'b','opcion'=>'800','correcta'=>false],
        ['letra'=>'c','opcion'=>'1,000','correcta'=>false],
        ['letra'=>'d','opcion'=>'500','correcta'=>true],
    ]
],
[
    'texto' => 'La capacidad de un refrigerador rectangular es de 48 metros cúbicos. Si tiene seis metros de largo por cuatro de ancho ¿cuál es su altura?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'2','correcta'=>true],
        ['letra'=>'b','opcion'=>'3','correcta'=>false],
        ['letra'=>'c','opcion'=>'4','correcta'=>false],
        ['letra'=>'d','opcion'=>'6','correcta'=>false],
    ]
],
[
    'texto' => 'Si 7 hombres hacen un pozo de 40 metros en 2 días ¿cuántos hombres se necesitan para hacerlo en medio día?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'14','correcta'=>false],
        ['letra'=>'b','opcion'=>'28','correcta'=>true],
        ['letra'=>'c','opcion'=>'21','correcta'=>false],
        ['letra'=>'d','opcion'=>'35','correcta'=>false],
    ]
],
[
    'texto' => 'A tiene $180.00; B tiene 2/3 de lo que tiene A y C 1/2 de lo que tiene B, ¿cuánto tienen todos juntos?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'270','correcta'=>false],
        ['letra'=>'b','opcion'=>'300','correcta'=>false],
        ['letra'=>'c','opcion'=>'330','correcta'=>false],
        ['letra'=>'d','opcion'=>'360','correcta'=>true],
    ]
],
[
    'texto' => 'Si un hombre corre 100 metros en 10 segundos ¿cuántos metros correrá como promedio 1/5 de segundo?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'2','correcta'=>true],
        ['letra'=>'b','opcion'=>'5','correcta'=>false],
        ['letra'=>'c','opcion'=>'10','correcta'=>false],
        ['letra'=>'d','opcion'=>'20','correcta'=>false],
    ]
],
[
    'texto' => 'Un hombre gasta 1/4 de su sueldo en casa y alimentos y 4/8 en otros gastos ¿qué tanto por ciento de su sueldo ahorra?',
    'tipo' => 'operation',
    'opciones' => [
        ['letra'=>'a','opcion'=>'75%','correcta'=>false],
        ['letra'=>'b','opcion'=>'50%','correcta'=>false],
        ['letra'=>'c','opcion'=>'12.5%','correcta'=>false],
        ['letra'=>'d','opcion'=>'25%','correcta'=>true],
    ]
],
];
        
        // Guardar preguntas y opciones
        foreach ($preguntasSerie5 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'V',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
/*
        ============================================================
        SERIE VI - Preguntas Sí/No (true_false)
        ============================================================
        */
        $preguntasSerie6 = [
[
    'texto' => 'La higiene es esencial para la salud.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Los taquígrafos usan el microscopio.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Los tiranos son justos con sus inferiores.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Las personas desamparadas están sujetas con frecuencia a la caridad.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Las personas venerables son por lo común respetadas.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Es el escorbuto un medicamento.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Es la amonestación una clase de instrumento musical.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Son los colores opacos preferidos para las banderas nacionales.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Las cosas misteriosas son a veces pavorosas.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Personas conscientes cometen alguna vez errores.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Son carnívoros los carneros.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Se dan asignaturas a los caballos.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Las cartas anónimas llevan alguna vez firma de quien las escribe.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Son discontinuos los sonidos intermitentes.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Las enfermedades estimulan el buen juicio.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Son siempre perversos los hechos premeditados.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'El contacto social tiende a reducir la timidez.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Son enfermas las personas que tienen mal carácter.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>false],
        ['letra'=>'b','opcion'=>'No','correcta'=>true],
    ]
],
[
    'texto' => 'Se caracteriza generalmente el rencor por la persistencia.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
[
    'texto' => 'Meticuloso quiere decir lo mismo que cuidadoso.',
    'tipo' => 'true_false',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Sí','correcta'=>true],
        ['letra'=>'b','opcion'=>'No','correcta'=>false],
    ]
],
];
        
        // Guardar preguntas y opciones
        foreach ($preguntasSerie6 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'VI',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
        /*
        ============================================================
        SERIE VII - Analogías (analogy)
        ============================================================
        */
        $preguntasSerie7 = [
[
    'texto' => 'ABRIGO es a USAR como PAN es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Comer','correcta'=>true],
        ['letra'=>'b','opcion'=>'Hambre','correcta'=>false],
        ['letra'=>'c','opcion'=>'Agua','correcta'=>false],
        ['letra'=>'d','opcion'=>'Cocinar','correcta'=>false],
    ]
],
[
    'texto' => 'SEMANA es a MES como MES es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Año','correcta'=>true],
        ['letra'=>'b','opcion'=>'Hora','correcta'=>false],
        ['letra'=>'c','opcion'=>'Minuto','correcta'=>false],
        ['letra'=>'d','opcion'=>'Siglo','correcta'=>false],
    ]
],
[
    'texto' => 'LEÓN es a ANIMAL como ROSA es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Olor','correcta'=>false],
        ['letra'=>'b','opcion'=>'Hoja','correcta'=>false],
        ['letra'=>'c','opcion'=>'Planta','correcta'=>true],
        ['letra'=>'d','opcion'=>'Espina','correcta'=>false],
    ]
],
[
    'texto' => 'LIBERTAD es a INDEPENDENCIA como CAUTIVERIO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Negro','correcta'=>false],
        ['letra'=>'b','opcion'=>'Esclavitud','correcta'=>true],
        ['letra'=>'c','opcion'=>'Libre','correcta'=>false],
        ['letra'=>'d','opcion'=>'Sufrir','correcta'=>false],
    ]
],
[
    'texto' => 'DECIR es a DIJO como ESTAR es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Cantar','correcta'=>false],
        ['letra'=>'b','opcion'=>'Estuvo','correcta'=>true],
        ['letra'=>'c','opcion'=>'Hablando','correcta'=>false],
        ['letra'=>'d','opcion'=>'Cantó','correcta'=>false],
    ]
],
[
    'texto' => 'LUNES es a MARTES como VIERNES es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Semana','correcta'=>false],
        ['letra'=>'b','opcion'=>'Jueves','correcta'=>false],
        ['letra'=>'c','opcion'=>'Día','correcta'=>false],
        ['letra'=>'d','opcion'=>'Sábado','correcta'=>true],
    ]
],
[
    'texto' => 'PLOMO es a PESADO como CORCHO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Botella','correcta'=>false],
        ['letra'=>'b','opcion'=>'Peso','correcta'=>false],
        ['letra'=>'c','opcion'=>'Ligero','correcta'=>true],
        ['letra'=>'d','opcion'=>'Flotar','correcta'=>false],
    ]
],
[
    'texto' => 'ÉXITO es a ALEGRÍA como FRACASO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Tristeza','correcta'=>true],
        ['letra'=>'b','opcion'=>'Suerte','correcta'=>false],
        ['letra'=>'c','opcion'=>'Fracasar','correcta'=>false],
        ['letra'=>'d','opcion'=>'Trabajo','correcta'=>false],
    ]
],
[
    'texto' => 'GATO es a TIGRE como PERRO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Lobo','correcta'=>true],
        ['letra'=>'b','opcion'=>'Ladrido','correcta'=>false],
        ['letra'=>'c','opcion'=>'Mordida','correcta'=>false],
        ['letra'=>'d','opcion'=>'Agarrar','correcta'=>false],
    ]
],
[
    'texto' => '4 es a 16 como 5 es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'7','correcta'=>false],
        ['letra'=>'b','opcion'=>'45','correcta'=>false],
        ['letra'=>'c','opcion'=>'35','correcta'=>false],
        ['letra'=>'d','opcion'=>'25','correcta'=>true],
    ]
],
[
    'texto' => 'LLORAR es a REÍR como TRISTE es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Muerte','correcta'=>false],
        ['letra'=>'b','opcion'=>'Alegre','correcta'=>true],
        ['letra'=>'c','opcion'=>'Mortaja','correcta'=>false],
        ['letra'=>'d','opcion'=>'Doctor','correcta'=>false],
    ]
],
[
    'texto' => 'VENENO es a MUERTE como ALIMENTO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Comer','correcta'=>false],
        ['letra'=>'b','opcion'=>'Pájaro','correcta'=>false],
        ['letra'=>'c','opcion'=>'Vida','correcta'=>true],
        ['letra'=>'d','opcion'=>'Malo','correcta'=>false],
    ]
],
[
    'texto' => '1 es a 3 como 9 es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'18','correcta'=>false],
        ['letra'=>'b','opcion'=>'27','correcta'=>true],
        ['letra'=>'c','opcion'=>'36','correcta'=>false],
        ['letra'=>'d','opcion'=>'45','correcta'=>false],
    ]
],
[
    'texto' => 'ALIMENTO es a HAMBRE como AGUA es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Beber','correcta'=>false],
        ['letra'=>'b','opcion'=>'Claro','correcta'=>false],
        ['letra'=>'c','opcion'=>'Sed','correcta'=>true],
        ['letra'=>'d','opcion'=>'Puro','correcta'=>false],
    ]
],
[
    'texto' => 'AQUÍ es a ALLÍ como ESTE es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Estos','correcta'=>false],
        ['letra'=>'b','opcion'=>'Aquel','correcta'=>true],
        ['letra'=>'c','opcion'=>'Ese','correcta'=>false],
        ['letra'=>'d','opcion'=>'Entonces','correcta'=>false],
    ]
],
[
    'texto' => 'TIGRE es a PELO como TRUCHA es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Agua','correcta'=>false],
        ['letra'=>'b','opcion'=>'Pez','correcta'=>false],
        ['letra'=>'c','opcion'=>'Escama','correcta'=>true],
        ['letra'=>'d','opcion'=>'Nadar','correcta'=>false],
    ]
],
[
    'texto' => 'PERVERTIDO es a DEPRAVADO como INCORRUPTO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Patria','correcta'=>false],
        ['letra'=>'b','opcion'=>'Honrado','correcta'=>true],
        ['letra'=>'c','opcion'=>'Canción','correcta'=>false],
        ['letra'=>'d','opcion'=>'Estudio','correcta'=>false],
    ]
],
[
    'texto' => 'B es a D como SEGUNDO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Tercero','correcta'=>false],
        ['letra'=>'b','opcion'=>'Último','correcta'=>false],
        ['letra'=>'c','opcion'=>'Cuarto','correcta'=>true],
        ['letra'=>'d','opcion'=>'Posterior','correcta'=>false],
    ]
],
[
    'texto' => 'ESTADO es a GOBERNADOR como EJÉRCITO es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Marina','correcta'=>false],
        ['letra'=>'b','opcion'=>'Soldado','correcta'=>false],
        ['letra'=>'c','opcion'=>'General','correcta'=>true],
        ['letra'=>'d','opcion'=>'Sargento','correcta'=>false],
    ]
],
    [
    'texto' => 'SUJETO es a predicado como NOMBRE es a:',
    'tipo' => 'analogy',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Preonombre','correcta'=>false],
        ['letra'=>'b','opcion'=>'Adverbio','correcta'=>false],
        ['letra'=>'c','opcion'=>'Verbo','correcta'=>false],
        ['letra'=>'d','opcion'=>'Adjetivo','correcta'=>true],
    ]
    ],
    ];
        
        // Guardar preguntas y opciones
        foreach ($preguntasSerie7 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'VII',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
        /*
        ============================================================
        SERIE VIII - Oraciones mezcladas (Verdadero/Falso)
        ============================================================
        */
$preguntasSerie8 = [
    [
        'texto' => 'con crecen los niños edad la',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'buena mar beber el para agua de es',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'lo es paz la guerra opuesto la a',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'caballos automóvil un que caminan los despacio más',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'consejo a veces es buen seguir un difícil',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'cuatrocientas todos páginas contienen libros los',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'crecen las que fresas el más roble',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'verdadera comparada no puede amistad ser la',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'envidia la perjudiciales gula son y la',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'nunca acciones premiadas las deben buenas ser',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'exteriores engañan nunca apariencias las nos',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'nunca es hombre las que acciones demuestran un lo',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'ciertas siempre la muerte de causan clases enfermedades',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'odio indeseables aversión sentimientos el son y la',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'frecuentemente por juzgar podemos acciones hombres nosotros sus a los',
        'tipo' => 'true_false',
        'correcta' => true
    ],
    [
        'texto' => 'una es sábana sarapes tan nunca los calientes como',
        'tipo' => 'true_false',
        'correcta' => false
    ],
    [
        'texto' => 'nunca que descuidados los tropiezan son',
        'tipo' => 'true_false',
        'correcta' => false
    ],
];

foreach ($preguntasSerie8 as $p) {

    // Crear la pregunta
    $pregunta = TermanPregunta::create([
        'test_id' => $test->id,
        'serie' => 'VIII',
        'tipo' => $p['tipo'],
        'texto' => $p['texto'],
    ]);

    // OPCIONES FIJAS PARA TRUE/FALSE
    $opciones = [
        ['letra' => 'a', 'texto' => 'Verdadero', 'correcta' => $p['correcta'] === true],
        ['letra' => 'b', 'texto' => 'Falso', 'correcta' => $p['correcta'] === false],
    ];

    // Guardar opciones
    foreach ($opciones as $op) {
        TermanOpcion::create([
            'pregunta_id' => $pregunta->id,
            'letra' => $op['letra'],
            'texto' => $op['texto'],
            'es_correcta' => $op['correcta'],
        ]);
    }
}


        /*
        ============================================================
        SERIE IX - Palabra que no corresponde (odd_one_out)
        ============================================================
        */
        // Cada lista con 5 opciones, una marcada como correcta
$preguntasSerie9 = [
[
    'texto' => 'saltar, correr, brincar, pararse, caminar',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Saltar','correcta'=>false],
        ['letra'=>'b','opcion'=>'Correr','correcta'=>false],
        ['letra'=>'c','opcion'=>'Brincar','correcta'=>false],
        ['letra'=>'d','opcion'=>'Pararse','correcta'=>true],
        ['letra'=>'e','opcion'=>'Caminar','correcta'=>false],
    ]
],
[
    'texto' => 'monarquía, comunista, demócrata, anarquista, católico',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Monarquía','correcta'=>false],
        ['letra'=>'b','opcion'=>'Comunista','correcta'=>false],
        ['letra'=>'c','opcion'=>'Demócrata','correcta'=>false],
        ['letra'=>'d','opcion'=>'Anarquista','correcta'=>false],
        ['letra'=>'e','opcion'=>'Católico','correcta'=>true],
    ]
],
[
    'texto' => 'muerte, duelo, paseo, pobreza, tristeza',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Muerte','correcta'=>false],
        ['letra'=>'b','opcion'=>'Duelo','correcta'=>false],
        ['letra'=>'c','opcion'=>'Paseo','correcta'=>true],
        ['letra'=>'d','opcion'=>'Pobreza','correcta'=>false],
        ['letra'=>'e','opcion'=>'Tristeza','correcta'=>false],
    ]
],
[
    'texto' => 'carpintero, doctor, abogado, ingeniero, profesor',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Carpintero','correcta'=>true],
        ['letra'=>'b','opcion'=>'Doctor','correcta'=>false],
        ['letra'=>'c','opcion'=>'Abogado','correcta'=>false],
        ['letra'=>'d','opcion'=>'Ingeniero','correcta'=>false],
        ['letra'=>'e','opcion'=>'Profesor','correcta'=>false],
    ]
],
[
    'texto' => 'cama, silla, plato, sofá, mesa',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Cama','correcta'=>false],
        ['letra'=>'b','opcion'=>'Silla','correcta'=>false],
        ['letra'=>'c','opcion'=>'Plato','correcta'=>true],
        ['letra'=>'d','opcion'=>'Sofá','correcta'=>false],
        ['letra'=>'e','opcion'=>'Mesa','correcta'=>false],
    ]
],
[
    'texto' => 'Francisco, Santiago, Juan, Sara, Guillermo',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Francisco','correcta'=>false],
        ['letra'=>'b','opcion'=>'Santiago','correcta'=>false],
        ['letra'=>'c','opcion'=>'Juan','correcta'=>false],
        ['letra'=>'d','opcion'=>'Sara','correcta'=>true],
        ['letra'=>'e','opcion'=>'Guillermo','correcta'=>false],
    ]
],
[
    'texto' => 'duro, áspero, liso, suave, dulce',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Duro','correcta'=>false],
        ['letra'=>'b','opcion'=>'Áspero','correcta'=>false],
        ['letra'=>'c','opcion'=>'Liso','correcta'=>false],
        ['letra'=>'d','opcion'=>'Suave','correcta'=>false],
        ['letra'=>'e','opcion'=>'Dulce','correcta'=>true],
    ]
],
[
    'texto' => 'digestión, oído, vista, olfato, tacto',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Digestión','correcta'=>true],
        ['letra'=>'b','opcion'=>'Oído','correcta'=>false],
        ['letra'=>'c','opcion'=>'Vista','correcta'=>false],
        ['letra'=>'d','opcion'=>'Olfato','correcta'=>false],
        ['letra'=>'e','opcion'=>'Tacto','correcta'=>false],
    ]
],
[
    'texto' => 'automóvil, bicicleta, guayín, telégrafo, tren',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Automóvil','correcta'=>false],
        ['letra'=>'b','opcion'=>'Bicicleta','correcta'=>false],
        ['letra'=>'c','opcion'=>'Guayín','correcta'=>false],
        ['letra'=>'d','opcion'=>'Telégrafo','correcta'=>true],
        ['letra'=>'e','opcion'=>'Tren','correcta'=>false],
    ]
],
[
    'texto' => 'abajo, acá, reciente, arriba, allá',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Abajo','correcta'=>false],
        ['letra'=>'b','opcion'=>'Acá','correcta'=>false],
        ['letra'=>'c','opcion'=>'Reciente','correcta'=>true],
        ['letra'=>'d','opcion'=>'Arriba','correcta'=>false],
        ['letra'=>'e','opcion'=>'Allá','correcta'=>false],
    ]
],
[
    'texto' => 'Hidalgo, Morelos, Bravo, Matamoros, Bolívar',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Hidalgo','correcta'=>false],
        ['letra'=>'b','opcion'=>'Morelos','correcta'=>false],
        ['letra'=>'c','opcion'=>'Bravo','correcta'=>false],
        ['letra'=>'d','opcion'=>'Matamoros','correcta'=>false],
        ['letra'=>'e','opcion'=>'Bolívar','correcta'=>true],
    ]
],
[
    'texto' => 'danés, galgo, buldog, pequinés, longhorn',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Danés','correcta'=>false],
        ['letra'=>'b','opcion'=>'Galgo','correcta'=>false],
        ['letra'=>'c','opcion'=>'Buldog','correcta'=>false],
        ['letra'=>'d','opcion'=>'Pequinés','correcta'=>false],
        ['letra'=>'e','opcion'=>'Longhorn','correcta'=>true],
    ]
],
[
    'texto' => 'tela, algodón, lino, seda, lana',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Tela','correcta'=>true],
        ['letra'=>'b','opcion'=>'Algodón','correcta'=>false],
        ['letra'=>'c','opcion'=>'Lino','correcta'=>false],
        ['letra'=>'d','opcion'=>'Seda','correcta'=>false],
        ['letra'=>'e','opcion'=>'Lana','correcta'=>false],
    ]
],
[
    'texto' => 'ira, odio, alegría, piedad, razonamiento',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Ira','correcta'=>false],
        ['letra'=>'b','opcion'=>'Odio','correcta'=>false],
        ['letra'=>'c','opcion'=>'Alegría','correcta'=>false],
        ['letra'=>'d','opcion'=>'Piedad','correcta'=>false],
        ['letra'=>'e','opcion'=>'Razonamiento','correcta'=>true],
    ]
],
[
    'texto' => 'Edison, Franklin, Marconi, Fulton, Shakespeare',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Edison','correcta'=>false],
        ['letra'=>'b','opcion'=>'Franklin','correcta'=>false],
        ['letra'=>'c','opcion'=>'Marconi','correcta'=>false],
        ['letra'=>'d','opcion'=>'Fulton','correcta'=>false],
        ['letra'=>'e','opcion'=>'Shakespeare','correcta'=>true],
    ]
],
[
    'texto' => 'mariposa, halcón, avestruz, petirrojo, golondrina',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'mariposa','correcta'=>true],
        ['letra'=>'b','opcion'=>'halcón','correcta'=>false],
        ['letra'=>'c','opcion'=>'avestruz','correcta'=>false],
        ['letra'=>'d','opcion'=>'petirrojo','correcta'=>false],
        ['letra'=>'e','opcion'=>'golondrina','correcta'=>false],
    ]
],
[
    'texto' => 'dar, prestar, perder, ahorrar, derrochar',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'dar','correcta'=>false],
        ['letra'=>'b','opcion'=>'prestar','correcta'=>false],
        ['letra'=>'c','opcion'=>'perder','correcta'=>false],
        ['letra'=>'d','opcion'=>'ahorrar','correcta'=>false],
        ['letra'=>'e','opcion'=>'derrochar','correcta'=>true],
    ]
],
[
    'texto' => 'Australia, Cuba, Córcega, Irlanda, España',
    'tipo' => 'odd_one_out',
    'opciones' => [
        ['letra'=>'a','opcion'=>'Australia','correcta'=>false],
        ['letra'=>'b','opcion'=>'Cuba','correcta'=>false],
        ['letra'=>'c','opcion'=>'Córcega','correcta'=>false],
        ['letra'=>'d','opcion'=>'Irlanda','correcta'=>true],
        ['letra'=>'e','opcion'=>'España','correcta'=>false],
    ]
],
];
  
// Guardar preguntas y opciones
        foreach ($preguntasSerie9 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'IX',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
        /*
        ============================================================
        SERIE X - Secuencias numéricas (sequence)
        ============================================================
        */
        // Cada secuencia con la opción correcta que completa el patrón
        $preguntasSerie10 = [
        [
    'texto' => '8, 7, 6, 5, 4, 3, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'2, 1','correcta'=>true],
        ['letra'=>'b','opcion'=>'4, 5','correcta'=>false],
        ['letra'=>'c','opcion'=>'9, 8','correcta'=>false],
        ['letra'=>'d','opcion'=>'0, -1','correcta'=>false],
    ]
],
[
    'texto' => '3, 8, 13, 18, 23, 28, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'33, 38','correcta'=>true],
        ['letra'=>'b','opcion'=>'30, 32','correcta'=>false],
        ['letra'=>'c','opcion'=>'35, 40','correcta'=>false],
        ['letra'=>'d','opcion'=>'36, 42','correcta'=>false],
    ]
],
[
    'texto' => '1, 2, 4, 8, 16, 32, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'64, 128','correcta'=>true],
        ['letra'=>'b','opcion'=>'48, 96','correcta'=>false],
        ['letra'=>'c','opcion'=>'60, 120','correcta'=>false],
        ['letra'=>'d','opcion'=>'100, 200','correcta'=>false],
    ]
],
[
    'texto' => '8, 8, 6, 6, 4, 4, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'2, 2','correcta'=>true],
        ['letra'=>'b','opcion'=>'3, 3','correcta'=>false],
        ['letra'=>'c','opcion'=>'0, 0','correcta'=>false],
        ['letra'=>'d','opcion'=>'1, 1','correcta'=>false],
    ]
],
[
    'texto' => '11 3/4, 12, 12 1/4, 12 1/2, 12 3/4, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'13, 13 1/4','correcta'=>true],
        ['letra'=>'b','opcion'=>'12 7/8, 13 1/8','correcta'=>false],
        ['letra'=>'c','opcion'=>'13 1/2, 13 3/4','correcta'=>false],
        ['letra'=>'d','opcion'=>'12 1/2, 12 3/4','correcta'=>false],
    ]
],
[
    'texto' => '8, 9, 12, 13, 16, 17, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'20, 21','correcta'=>true],
        ['letra'=>'b','opcion'=>'18, 19','correcta'=>false],
        ['letra'=>'c','opcion'=>'22, 23','correcta'=>false],
        ['letra'=>'d','opcion'=>'24, 25','correcta'=>false],
    ]
],
[
    'texto' => '16, 8, 4, 2, 1, 1/2, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'1/4, 1/8','correcta'=>true],
        ['letra'=>'b','opcion'=>'1/3, 1/6','correcta'=>false],
        ['letra'=>'c','opcion'=>'1/5, 1/10','correcta'=>false],
        ['letra'=>'d','opcion'=>'2, 1','correcta'=>false],
    ]
],
[
    'texto' => '31.3, 40.3, 49.3, 58.3, 67.3, 76.3, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'85.3, 94.3','correcta'=>true],
        ['letra'=>'b','opcion'=>'80.3, 90.3','correcta'=>false],
        ['letra'=>'c','opcion'=>'95.3, 104.3','correcta'=>false],
        ['letra'=>'d','opcion'=>'100.3, 110.3','correcta'=>false],
    ]
],
[
    'texto' => '3, 5, 4, 6, 5, 7, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'6, 8','correcta'=>true],
        ['letra'=>'b','opcion'=>'7, 9','correcta'=>false],
        ['letra'=>'c','opcion'=>'8, 10','correcta'=>false],
        ['letra'=>'d','opcion'=>'5, 7','correcta'=>false],
    ]
],
[
    'texto' => '7, 11, 15, 16, 20, 24, 25, 29, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'33, 37','correcta'=>true],
        ['letra'=>'b','opcion'=>'30, 34','correcta'=>false],
        ['letra'=>'c','opcion'=>'35, 39','correcta'=>false],
        ['letra'=>'d','opcion'=>'40, 44','correcta'=>false],
    ]
],
[
    'texto' => '1/25, 1/5, 1, 5, ...',
    'tipo' => 'sequence',
    'opciones' => [
        ['letra'=>'a','opcion'=>'25, 125','correcta'=>true],
        ['letra'=>'b','opcion'=>'10, 50','correcta'=>false],
        ['letra'=>'c','opcion'=>'20, 100','correcta'=>false],
        ['letra'=>'d','opcion'=>'30, 150','correcta'=>false],
    ]
],
];

// Guardar preguntas y opciones
        foreach ($preguntasSerie10 as $p) {

            // Crear pregunta
            $pregunta = TermanPregunta::create([
                'test_id' => $test->id,
                'serie' => 'X',
                'tipo' => $p['tipo'],
                'texto' => $p['texto'],
            ]);

            // Crear opciones
            foreach ($p['opciones'] as $op) {
                TermanOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'letra' => $op['letra'],
                    'texto' => $op['opcion'],
                    'es_correcta' => $op['correcta'],
                ]);
            }
        }
    }

}
