<?php

namespace App\Observers;

use App\Models\Torneo;
use App\Observers\Concerns\ValidaReglasDeNegocio;
use Illuminate\Support\Str;

class TorneoObserver
{
    use ValidaReglasDeNegocio;

    public function creating(Torneo $torneo): void
    {
        if (blank($torneo->slug)) {
            $torneo->slug = Str::slug($torneo->nombre);
        }

        // Token no adivinable para el enlace público del torneo.
        if (blank($torneo->token_publico)) {
            $torneo->token_publico = Str::random(40);
        }
    }

    public function saving(Torneo $torneo): void
    {
        $errores = [];

        if ($torneo->fecha_fin && $torneo->fecha_inicio && $torneo->fecha_fin->lt($torneo->fecha_inicio)) {
            $errores['fecha_fin'] = 'La fecha de fin no puede ser anterior a la fecha de inicio.';
        }

        $this->rechazarSiHayErrores($errores);
    }
}
