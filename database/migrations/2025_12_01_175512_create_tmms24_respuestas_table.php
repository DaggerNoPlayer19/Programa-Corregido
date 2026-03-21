<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tmms24_respuestas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alumno_id');
            $table->unsignedBigInteger('test_asignado_id')->nullable(); // id del registro en la tabla que guarda tests asignados
            $table->unsignedInteger('pregunta_numero'); // 1..24
            $table->tinyInteger('respuesta')->nullable(); // 1..5 o null si no contestó
            $table->timestamps();

            $table->index('alumno_id');
            $table->index('test_asignado_id');
            // fk a alumnos (si tu tabla alumnos usa id)
            $table->foreign('alumno_id')->references('id')->on('alumnos')->onDelete('cascade');
            // NOTA: no agregamos FK para test_asignado_id porque el nombre de tu tabla de asignaciones puede variar.
        });
    }
    public function down() {
        Schema::dropIfExists('tmms24_respuestas');
    }
};