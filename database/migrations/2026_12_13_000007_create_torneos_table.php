<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liga_id')->constrained('ligas')->restrictOnDelete();
            $table->string('nombre', 150);
            $table->string('slug', 150);
            $table->string('token_publico', 64)->unique();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->string('formato', 30)->default('liga');
            $table->unsignedTinyInteger('puntos_victoria')->default(3);
            $table->unsignedTinyInteger('puntos_empate')->default(1);
            $table->unsignedTinyInteger('puntos_derrota')->default(0);
            $table->string('estado', 20)->default('configuracion');
            $table->timestamps();

            $table->unique(['liga_id', 'slug']);
            $table->index('estado');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE torneos ADD CONSTRAINT chk_torneos_fechas CHECK (fecha_fin IS NULL OR fecha_fin >= fecha_inicio)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('torneos');
    }
};
