<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sistema_id')->constrained()->onDelete('cascade');
            $table->string('dia');
            $table->string('modulo');
            $table->string('materia');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('horarios');
    }
};