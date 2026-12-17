<?php

namespace App\Observers;

use App\Models\Equipo;
use App\Models\Torneo;
use App\Models\TorneoEquipo;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class TorneoEquipoObserver
{
    use ValidaReglasDeNegocio;

    public function saving(TorneoEquipo $inscripcion): void
    {
        $errores = [];

        $torneo = Torneo::find($inscripcion->torneo_id);
        $equipo = Equipo::find($inscripcion->equipo_id);

        if ($torneo && $equipo && (int) $torneo->liga_id !== (int) $equipo->liga_id) {
            $errores['equipo_id'] = 'El equipo debe pertenecer a la misma liga que el torneo.';
        }

        $this->rechazarSiHayErrores($errores);
    }
}
