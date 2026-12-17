<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jornada_id')->constrained('jornadas')->restrictOnDelete();
            // Sin acción referencial (RESTRICT implícito): MySQL no permite
            // CASCADE/SET NULL en columnas usadas por un CHECK.
            $table->foreignId('equipo_local_id')->constrained('torneos_equipos');
            $table->foreignId('equipo_visitante_id')->constrained('torneos_equipos');
            $table->unsignedTinyInteger('goles_local')->nullable();
            $table->unsignedTinyInteger('goles_visitante')->nullable();
            $table->dateTime('fecha_hora')->nullable();
            $table->string('ubicacion', 150)->nullable();
            $table->string('estado', 20)->default('programado');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['jornada_id', 'estado']);
            $table->index('fecha_hora');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE partidos ADD CONSTRAINT chk_partidos_equipos_distintos CHECK (equipo_local_id <> equipo_visitante_id)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
