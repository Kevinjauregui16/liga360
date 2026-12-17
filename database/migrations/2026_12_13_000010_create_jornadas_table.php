<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jornadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->cascadeOnDelete();
            $table->unsignedSmallInteger('numero');
            $table->string('nombre', 100)->nullable();
            $table->date('fecha')->nullable();
            $table->timestamps();

            $table->unique(['torneo_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jornadas');
    }
};
