<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tmms24_tests_profesor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profesor_id');
            $table->unsignedBigInteger('test_asignado_id')->nullable(); // vínculo con el registro que asignó test
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->foreign('profesor_id')->references('id')->on('profesores')->onDelete('cascade');
            $table->foreign('test_asignado_id')->references('id')->on('profesor_test_asignacion')->onDelete('cascade');
        });
    }
    
    public function down() {
        Schema::dropIfExists('tmms24_tests_profesor');
    }
};