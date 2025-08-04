<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('parametros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sistema_id')->constrained()->onDelete('cascade');
            $table->float('temperatura');
            $table->float('iluminacion');
            $table->string('calidad_del_aire');
            $table->string('posicion_ventanas');
            $table->integer('altura');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('parametros');
    }
};