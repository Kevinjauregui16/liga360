<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Historial de pertenencia de jugadores a equipos. Una baja no elimina el
 * registro: se marca fecha_baja y activo = false.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos_jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->cascadeOnDelete();
            $table->foreignId('jugador_id')->constrained('jugadores')->cascadeOnDelete();
            $table->date('fecha_ingreso');
            $table->date('fecha_baja')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['equipo_id', 'activo']);
            $table->index(['jugador_id', 'activo']);
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE equipos_jugadores ADD CONSTRAINT chk_equipos_jugadores_fechas CHECK (fecha_baja IS NULL OR fecha_baja >= fecha_ingreso)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos_jugadores');
    }
};
