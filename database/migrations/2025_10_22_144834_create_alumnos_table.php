<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlumnosTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('correo')->unique();
            $table->string('matricula')->unique();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->date('fecha_nacimiento')->nullable();
            $table->text('descripcion')->nullable(); // 🔹 nuevo campo descripción
            $table->unsignedBigInteger('carrera_id')->nullable(); // 🔹 relación con carrera
            $table->foreign('carrera_id')
                  ->references('idcarrera')
                  ->on('carreras')
                  ->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('alumnos');
    }
}
