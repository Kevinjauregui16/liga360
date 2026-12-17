<?php

namespace App\Observers;

use App\Enums\EstadoPartido;
use App\Models\EstadisticaJugador;
use App\Models\Partido;
use App\Models\TorneoJugador;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class EstadisticaJugadorObserver
{
    use ValidaReglasDeNegocio;

    public function saving(EstadisticaJugador $estadistica): void
    {
        $errores = [];

        $partido = Partido::find($estadistica->partido_id);
        $torneoJugador = TorneoJugador::find($estadistica->torneo_jugador_id);

        if (! $partido || ! $torneoJugador) {
            return; // Las llaves foráneas rechazarán el registro.
        }

        if ($partido->estado !== EstadoPartido::Jugado) {
            $errores['partido_id'] = 'Sólo se registran estadísticas de partidos jugados.';
        }

        $equiposDelPartido = [(int) $partido->equipo_local_id, (int) $partido->equipo_visitante_id];

        if (! in_array((int) $torneoJugador->torneo_equipo_id, $equiposDelPartido, true)) {
            $errores['torneo_jugador_id'] = 'El jugador no pertenece a ninguno de los equipos del partido.';
        }

        if ($estadistica->tarjetas_amarillas > 2) {
            $errores['tarjetas_amarillas'] = 'Un jugador no puede recibir más de 2 tarjetas amarillas en un partido.';
        }

        if ($estadistica->tarjetas_rojas > 1) {
            $errores['tarjetas_rojas'] = 'Un jugador no puede recibir más de 1 tarjeta roja en un partido.';
        }

        $this->rechazarSiHayErrores($errores);
    }
}
