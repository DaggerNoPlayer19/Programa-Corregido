<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreguntasAndTestsSeeder extends Seeder
{
    public function run()
    {
        $id1 = DB::table('preguntas')->insertGetId(['Pregunta' => '¿Qué es Laravel?']);
        $id2 = DB::table('preguntas')->insertGetId(['Pregunta' => '¿Qué es PHP?']);
        $id4 = DB::table('preguntas')->insertGetId(['Pregunta' => 'como te sientes hoy?']);
        $id3 = DB::table('preguntas')->insertGetId(['Pregunta' => 'Explica el patrón MVC.']);
        $id6 = DB::table('preguntas')->insertGetId(['Pregunta' => '¿Prefieres trabajar en equipo o solo?']);

        DB::table('test01')->insert([
            ['ID_Test' => 'test01', 'ID_Pregunta' => $id1],
            ['ID_Test' => 'test01', 'ID_Pregunta' => $id2],
            ['ID_Test' => 'test01', 'ID_Pregunta' => $id4],
            ['ID_Test' => 'test01', 'ID_Pregunta' => $id6],
        ]);

        DB::table('test02')->insert([
            ['ID_Test' => 'test02', 'ID_Pregunta' => $id3],
        ]);
    }
}
// esta mamada no srive 