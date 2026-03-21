<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tmms24_respuestas_profesor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profesor_id');
            $table->unsignedBigInteger('test_asignado_id')->nullable(); // id del registro en la tabla que guarda tests asignados
            $table->unsignedInteger('pregunta_numero'); // 1..24
            $table->tinyInteger('respuesta')->nullable(); // 1..5 o null si no contestó
            $table->timestamps();

            $table->index('profesor_id');
            $table->index('test_asignado_id');
            
            // Foreign keys
            $table->foreign('profesor_id')->references('id')->on('profesores')->onDelete('cascade');
            $table->foreign('test_asignado_id')->references('id')->on('profesor_test_asignacion')->onDelete('cascade');
            
            // Opcional: relación con la tabla de preguntas si quieres mantener integridad referencial
            // $table->foreign('pregunta_numero')->references('numero')->on('tmms24_preguntas');
        });
    }
    
    public function down() {
        Schema::dropIfExists('tmms24_respuestas_profesor');
    }
};