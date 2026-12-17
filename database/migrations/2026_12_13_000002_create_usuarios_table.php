<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            // Nullable únicamente para el superadministrador, que opera sobre todas las ligas.
            // Sin liga, Usuario::perteneceALiga() devuelve false para cualquier otro rol.
            $table->foreignId('liga_id')->nullable()->constrained('ligas')->restrictOnDelete();
            $table->string('nombre', 150);
            $table->string('correo')->unique();
            $table->string('contrasena');
            $table->string('telefono', 20)->nullable();
            $table->boolean('activo')->default(true);
            // Token de "recordarme" de la sesión web (equivalente a remember_token).
            $table->string('token_recordar', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
