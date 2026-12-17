<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Inscripción de un equipo en un torneo. Los partidos y las plantillas
 * se relacionan con esta tabla (no con equipos) para garantizar que todo
 * participante pertenezca al torneo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('torneos_equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->cascadeOnDelete();
            $table->foreignId('equipo_id')->constrained('equipos')->restrictOnDelete();
            $table->string('estado', 20)->default('inscrito');
            $table->timestamps();

            $table->unique(['torneo_id', 'equipo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('torneos_equipos');
    }
};
