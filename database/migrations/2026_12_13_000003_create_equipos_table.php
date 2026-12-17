<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liga_id')->constrained('ligas')->restrictOnDelete();
            $table->string('nombre', 150);
            $table->string('escudo')->nullable();
            $table->string('categoria', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['liga_id', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
