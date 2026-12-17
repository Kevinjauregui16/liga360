<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estadisticas_jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->cascadeOnDelete();
            $table->foreignId('torneo_jugador_id')->constrained('torneos_jugadores')->restrictOnDelete();
            $table->unsignedTinyInteger('goles')->default(0);
            $table->unsignedTinyInteger('asistencias')->default(0);
            $table->unsignedTinyInteger('tarjetas_amarillas')->default(0);
            $table->unsignedTinyInteger('tarjetas_rojas')->default(0);
            $table->timestamps();

            $table->unique(['partido_id', 'torneo_jugador_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadisticas_jugadores');
    }
};
