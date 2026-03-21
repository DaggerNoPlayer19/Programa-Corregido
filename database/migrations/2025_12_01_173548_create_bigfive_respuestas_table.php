<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('bigfive_respuestas', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('test_id');
        $table->unsignedBigInteger('pregunta_id');
        $table->unsignedBigInteger('alumno_id');
        $table->integer('respuesta')->nullable(); // 1 a 5
        $table->timestamps();

        $table->foreign('test_id')->references('id')->on('bigfive_tests')->onDelete('cascade');
        $table->foreign('pregunta_id')->references('id')->on('bigfive_preguntas')->onDelete('cascade');
        $table->foreign('alumno_id')->references('id')->on('alumnos')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bigfive_respuestas');
    }
};
