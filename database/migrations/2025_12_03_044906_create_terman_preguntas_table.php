<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('terman_preguntas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('test_id')->constrained('terman_tests')->onDelete('cascade');

            $table->string('serie');  
            $table->string('tipo');   
            $table->text('texto');

            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('terman_preguntas');
    }
};
