<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('terman_opciones', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pregunta_id');
            $table->string('letra');       // a, b, c...
            $table->string('texto');       // texto de la opción
            $table->boolean('es_correcta')->default(false);

            $table->timestamps();

            $table->foreign('pregunta_id')
                  ->references('id')->on('terman_preguntas')
                  ->onDelete('cascade');
        });
    }

    public function down() {
        Schema::dropIfExists('terman_opciones');
    }
};

