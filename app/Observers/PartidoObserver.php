<?php

namespace App\Observers;

use App\Enums\EstadoPartido;
use App\Models\Jornada;
use App\Models\Partido;
use App\Models\TorneoEquipo;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class PartidoObserver
{
    use ValidaReglasDeNegocio;

    public function saving(Partido $partido): void
    {
        $errores = [];

        if ((int) $partido->equipo_local_id === (int) $partido->equipo_visitante_id) {
            $errores['equipo_visitante_id'] = 'El equipo local y el visitante deben ser diferentes.';
        }

        $jornada = Jornada::find($partido->jornada_id);

        if ($jornada) {
            $inscripcionesValidas = TorneoEquipo::where('torneo_id', $jornada->torneo_id)
                ->whereIn('id', [$partido->equipo_local_id, $partido->equipo_visitante_id])
                ->pluck('id')
                ->map(fn ($id) => (int) $id);

            if (! $inscripcionesValidas->contains((int) $partido->equipo_local_id)) {
                $errores['equipo_local_id'] = 'El equipo local no está inscrito en el torneo de la jornada.';
            }

            if (! $inscripcionesValidas->contains((int) $partido->equipo_visitante_id)) {
                $errores['equipo_visitante_id'] = 'El equipo visitante no está inscrito en el torneo de la jornada.';
            }
        }

        // Sólo los partidos jugados tienen marcador; así los programados,
        // aplazados o cancelados nunca afectan la tabla de posiciones.
        $tieneMarcador = $partido->goles_local !== null || $partido->goles_visitante !== null;

        if ($partido->estado === EstadoPartido::Jugado) {
            if ($partido->goles_local === null || $partido->goles_visitante === null) {
                $errores['goles_local'] = 'Un partido jugado debe registrar los goles de ambos equipos.';
            }
        } elseif ($tieneMarcador) {
            $errores['estado'] = 'Sólo un partido jugado puede tener marcador.';
        }

        $this->rechazarSiHayErrores($errores);
    }
}
