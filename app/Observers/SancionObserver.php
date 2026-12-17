<?php

namespace App\Observers;

use App\Models\Jornada;
use App\Models\Partido;
use App\Models\Sancion;
use App\Models\TorneoJugador;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class SancionObserver
{
    use ValidaReglasDeNegocio;

    public function saving(Sancion $sancion): void
    {
        $errores = [];

        $torneoJugador = TorneoJugador::with('torneoEquipo')->find($sancion->torneo_jugador_id);

        if ($torneoJugador && (int) $torneoJugador->torneoEquipo->torneo_id !== (int) $sancion->torneo_id) {
            $errores['torneo_jugador_id'] = 'El jugador sancionado no pertenece a este torneo.';
        }

        if ($sancion->partido_id) {
            $partido = Partido::find($sancion->partido_id);
            $torneoDelPartido = $partido ? Jornada::whereKey($partido->jornada_id)->value('torneo_id') : null;

            if ($partido && (int) $torneoDelPartido !== (int) $sancion->torneo_id) {
                $errores['partido_id'] = 'El partido no pertenece a este torneo.';
            }
        }

        if ($sancion->partidos_cumplidos > $sancion->partidos_suspension) {
            $errores['partidos_cumplidos'] = 'Los partidos cumplidos no pueden superar los partidos de suspensión.';
        }

        $this->rechazarSiHayErrores($errores);
    }
}
