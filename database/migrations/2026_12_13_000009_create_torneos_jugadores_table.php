<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Plantilla de un equipo inscrito en un torneo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('torneos_jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_equipo_id')->constrained('torneos_equipos')->cascadeOnDelete();
            $table->foreignId('jugador_id')->constrained('jugadores')->restrictOnDelete();
            $table->unsignedTinyInteger('numero_camiseta')->nullable();
            $table->string('posicion', 30)->nullable();
            $table->string('estado', 20)->default('activo');
            $table->timestamps();

            $table->unique(['torneo_equipo_id', 'jugador_id']);
            // Dorsal único dentro de la plantilla (MySQL permite varios NULL).
            $table->unique(['torneo_equipo_id', 'numero_camiseta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('torneos_jugadores');
    }
};
