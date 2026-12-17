<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->restrictOnDelete();
            $table->foreignId('torneo_jugador_id')->constrained('torneos_jugadores')->restrictOnDelete();
            $table->foreignId('partido_id')->nullable()->constrained('partidos')->nullOnDelete();
            $table->string('tipo', 30);
            $table->text('motivo');
            $table->unsignedTinyInteger('partidos_suspension')->default(0);
            $table->unsignedTinyInteger('partidos_cumplidos')->default(0);
            $table->string('estado', 20)->default('pendiente');
            $table->timestamps();

            $table->index(['torneo_id', 'estado']);
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE sanciones ADD CONSTRAINT chk_sanciones_partidos CHECK (partidos_cumplidos <= partidos_suspension)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sanciones');
    }
};
