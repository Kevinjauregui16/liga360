<?php

namespace App\Observers;

use App\Models\EquipoJugador;
use App\Models\Jugador;
use App\Models\TorneoEquipo;
use App\Models\TorneoJugador;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class TorneoJugadorObserver
{
    use ValidaReglasDeNegocio;

    public function saving(TorneoJugador $registro): void
    {
        $errores = [];

        $inscripcion = TorneoEquipo::with('torneo')->find($registro->torneo_equipo_id);
        $jugador = Jugador::find($registro->jugador_id);

        if (! $inscripcion || ! $jugador) {
            return; // Las llaves foráneas rechazarán el registro.
        }

        if ((int) $jugador->liga_id !== (int) $inscripcion->torneo->liga_id) {
            $errores['jugador_id'] = 'El jugador debe pertenecer a la misma liga que el torneo.';
        }

        $perteneceAlEquipo = EquipoJugador::where('equipo_id', $inscripcion->equipo_id)
            ->where('jugador_id', $jugador->id)
            ->where('activo', true)
            ->exists();

        if (! $perteneceAlEquipo) {
            $errores['jugador_id'] = 'El jugador debe pertenecer activamente al equipo para integrarse a su plantilla.';
        }

        // Un jugador sólo puede estar en una plantilla por torneo.
        $enOtraPlantilla = TorneoJugador::where('jugador_id', $jugador->id)
            ->where('torneo_equipo_id', '!=', $inscripcion->id)
            ->whereHas('torneoEquipo', fn ($q) => $q->where('torneo_id', $inscripcion->torneo_id))
            ->exists();

        if ($enOtraPlantilla) {
            $errores['jugador_id'] = 'El jugador ya está registrado con otro equipo en este torneo.';
        }

        $this->rechazarSiHayErrores($errores);
    }
}
