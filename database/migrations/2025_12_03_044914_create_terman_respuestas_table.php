<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('terman_respuestas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('test_id')->constrained('terman_tests')->onDelete('cascade');
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            $table->foreignId('pregunta_id')->constrained('terman_preguntas')->onDelete('cascade');

            $table->string('respuesta')->nullable();

            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('terman_respuestas');
    }
};

