<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tmms24_preguntas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('numero')->unique(); // 1..24
            $table->text('texto');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('tmms24_preguntas');
    }
};
