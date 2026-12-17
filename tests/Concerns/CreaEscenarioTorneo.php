<?php

namespace Tests\Concerns;

use App\Enums\EstadoPartido;
use App\Models\Equipo;
use App\Models\EquipoJugador;
use App\Models\Jornada;
use App\Models\Jugador;
use App\Models\Liga;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\TorneoEquipo;
use App\Models\TorneoJugador;

/**
 * Construye un torneo mínimo: 2 equipos inscritos con 1 jugador cada uno
 * y una jornada con un partido programado.
 */
trait CreaEscenarioTorneo
{
    protected function crearEscenario(): object
    {
        $liga = Liga::factory()->create();
        $torneo = Torneo::factory()->for($liga)->create();

        $local = Equipo::factory()->for($liga)->create();
        $visitante = Equipo::factory()->for($liga)->create();

        $jugadorLocal = $this->crearJugadorEnEquipo($local);
        $jugadorVisitante = $this->crearJugadorEnEquipo($visitante);

        $inscripcionLocal = TorneoEquipo::create(['torneo_id' => $torneo->id, 'equipo_id' => $local->id]);
        $inscripcionVisitante = TorneoEquipo::create(['torneo_id' => $torneo->id, 'equipo_id' => $visitante->id]);

        $plantillaLocal = TorneoJugador::create([
            'torneo_equipo_id' => $inscripcionLocal->id,
            'jugador_id' => $jugadorLocal->id,
            'numero_camiseta' => 9,
        ]);
        $plantillaVisitante = TorneoJugador::create([
            'torneo_equipo_id' => $inscripcionVisitante->id,
            'jugador_id' => $jugadorVisitante->id,
            'numero_camiseta' => 10,
        ]);

        $jornada = Jornada::create(['torneo_id' => $torneo->id, 'numero' => 1]);

        $partido = Partido::create([
            'jornada_id' => $jornada->id,
            'equipo_local_id' => $inscripcionLocal->id,
            'equipo_visitante_id' => $inscripcionVisitante->id,
            'estado' => EstadoPartido::Programado,
        ]);

        return (object) compact(
            'liga', 'torneo', 'local', 'visitante', 'jugadorLocal', 'jugadorVisitante',
            'inscripcionLocal', 'inscripcionVisitante', 'plantillaLocal', 'plantillaVisitante',
            'jornada', 'partido',
        );
    }

    protected function crearJugadorEnEquipo(Equipo $equipo): Jugador
    {
        $jugador = Jugador::factory()->create(['liga_id' => $equipo->liga_id]);

        EquipoJugador::create([
            'equipo_id' => $equipo->id,
            'jugador_id' => $jugador->id,
            'fecha_ingreso' => now()->subMonth()->toDateString(),
        ]);

        return $jugador;
    }

    protected function marcarJugado(Partido $partido, int $golesLocal, int $golesVisitante): Partido
    {
        $partido->update([
            'estado' => EstadoPartido::Jugado,
            'goles_local' => $golesLocal,
            'goles_visitante' => $golesVisitante,
        ]);

        return $partido;
    }
}
