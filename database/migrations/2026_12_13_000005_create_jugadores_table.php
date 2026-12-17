<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liga_id')->constrained('ligas')->restrictOnDelete();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('fotografia')->nullable();
            $table->timestamps();

            $table->index(['liga_id', 'apellidos', 'nombres']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jugadores');
    }
};
