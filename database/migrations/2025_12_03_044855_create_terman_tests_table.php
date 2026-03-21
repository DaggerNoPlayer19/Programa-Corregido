<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('terman_tests', function (Blueprint $table) {
            $table->id();

            // Datos del test
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('duracion_minutos')->default(40);

            // Relación con alumno
            $table->unsignedBigInteger('alumno_id')->nullable();
            $table->foreign('alumno_id')->references('id')->on('alumnos')->onDelete('cascade');

            // Tiempos
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->integer('tiempo_total_minutos')->default(40);

            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('terman_tests');
    }
};

