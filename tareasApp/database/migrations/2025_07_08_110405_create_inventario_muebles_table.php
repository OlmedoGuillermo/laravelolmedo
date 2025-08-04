<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('inventario_muebles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sistema_id')->constrained()->onDelete('cascade');
            $table->string('tipo');
            $table->integer('cantidad');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('inventario_muebles');
    }
};