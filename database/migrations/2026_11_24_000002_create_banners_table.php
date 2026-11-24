<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 160);
            $table->string('subtitulo', 255)->nullable();
            $table->string('texto_boton', 80)->nullable();
            $table->string('imagen', 255);
            $table->string('destino_tipo', 30)->default('catalogo');
            $table->string('destino_valor', 255)->nullable();
            $table->unsignedInteger('orden')->default(1);
            $table->unsignedSmallInteger('duracion_segundos')->default(5);
            $table->boolean('activo')->default(true);
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
