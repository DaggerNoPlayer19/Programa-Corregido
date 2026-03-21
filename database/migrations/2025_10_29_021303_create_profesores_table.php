<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('profesores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('correo')->unique();
            $table->string('numero_empleado')->unique();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->date('fecha_nacimiento');
            $table->text('descripcion')->nullable(); // Nueva columna
            $table->softDeletes(); // Para dar de baja sin eliminar físicamente
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('profesores');
    }
};
