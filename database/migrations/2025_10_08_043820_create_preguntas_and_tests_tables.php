<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabla preguntas
        Schema::create('preguntas', function (Blueprint $table) {
            $table->increments('ID');
            $table->text('Pregunta');
        });

        // Crear 6 tablas test01..test06
        for ($i = 1; $i <= 6; $i++) {
            $tableName = 'test0' . $i;

            Schema::create($tableName, function (Blueprint $table) {
                $table->increments('id');
                $table->string('ID_Test', 10);
                $table->unsignedInteger('ID_Pregunta');
                $table->foreign('ID_Pregunta')->references('ID')->on('preguntas')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        for ($i = 6; $i >= 1; $i--) {
            Schema::dropIfExists('test0' . $i);
        }

        Schema::dropIfExists('preguntas');
    }
};
