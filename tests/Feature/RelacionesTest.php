<?php

namespace Tests\Feature;

use App\Enums\EstadoInscripcion;
use App\Enums\EstadoPartido;
use App\Enums\EstadoSancion;
use App\Enums\EstadoTorneo;
use App\Enums\TipoSancion;
use App\Models\EstadisticaJugador;
use App\Models\Partido;
use App\Models\RepresentanteEquipo;
use App\Models\Sancion;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreaEscenarioTorneo;
use Tests\TestCase;

class RelacionesTest extends TestCase
{
    use CreaEscenarioTorneo, RefreshDatabase;

    public function test_relaciones_de_liga_equipos_y_representantes(): void
    {
        $e = $this->crearEscenario();
        $usuario = Usuario::factory()->create(['liga_id' => $e->liga->id]);

        $e->local->representantes()->attach($usuario->id, ['principal' => true]);
        $e->visitante->representantes()->attach($usuario->id);

        $this->assertTrue($usuario->liga->is($e->liga));
        $this->assertCount(1, $e->liga->usuarios);
        $this->assertCount(2, $e->liga->equipos);
        $this->assertCount(1, $e->liga->torneos);
        $this->assertCount(2, $usuario->equiposRepresentados);
        $this->assertTrue($e->local->representantes->first()->pivot->principal);
        $this->assertInstanceOf(RepresentanteEquipo::class, $e->local->asignacionesRepresentantes->first());
    }

    public function test_historial_de_jugadores_en_equipos(): void
    {
        $e = $this->crearEscenario();

        $e->local->historialJugadores()->first()->update(['activo' => false, 'fecha_baja' => now()->toDateString()]);
        $e->local->jugadores()->attach($e->jugadorLocal->id, ['fecha_ingreso' => now()->toDateString(), 'activo' => true]);

        $this->assertCount(2, $e->jugadorLocal->historialEquipos, 'El historial conserva la baja y el reingreso');
        $this->assertCount(1, $e->local->fresh()->jugadoresActivos);
    }

    public function test_relaciones_de_torneo_inscripciones_plantillas_y_partidos(): void
    {
        $e = $this->crearEscenario();
        $torneo = $e->torneo->fresh();

        $this->assertSame(EstadoTorneo::Configuracion, $torneo->estado);
        $this->assertNotEmpty($torneo->token_publico);
        $this->assertCount(2, $torneo->equipos);
        $this->assertSame(EstadoInscripcion::Inscrito, $torneo->inscripciones->first()->estado);
        $this->assertCount(2, $torneo->jugadoresInscritos);
        $this->assertCount(1, $torneo->jornadas);
        $this->assertCount(1, $torneo->partidos);
        $this->assertCount(1, $e->inscripcionLocal->plantilla);
        $this->assertTrue($e->inscripcionLocal->jugadores->first()->is($e->jugadorLocal));
        $this->assertCount(1, $e->jugadorLocal->participacionesTorneos);
        $this->assertCount(1, $e->local->torneos);

        $partido = $e->partido->fresh();
        $this->assertTrue($partido->jornada->is($e->jornada));
        $this->assertTrue($partido->equipoLocal->equipo->is($e->local));
        $this->assertTrue($partido->equipoVisitante->equipo->is($e->visitante));
        $this->assertCount(1, $e->inscripcionLocal->partidosComoLocal);
        $this->assertCount(1, $e->inscripcionVisitante->partidosComoVisitante);
    }

    public function test_relaciones_de_estadisticas_y_sanciones(): void
    {
        $e = $this->crearEscenario();
        $this->marcarJugado($e->partido, 2, 1);

        EstadisticaJugador::create(['partido_id' => $e->partido->id, 'torneo_jugador_id' => $e->plantillaLocal->id, 'goles' => 2, 'tarjetas_rojas' => 1]);
        Sancion::create([
            'torneo_id' => $e->torneo->id,
            'torneo_jugador_id' => $e->plantillaLocal->id,
            'partido_id' => $e->partido->id,
            'tipo' => TipoSancion::TarjetaRoja,
            'motivo' => 'Juego brusco grave',
            'partidos_suspension' => 2,
        ]);

        $this->assertCount(1, $e->partido->estadisticas);
        $this->assertCount(1, $e->plantillaLocal->estadisticas);
        $this->assertCount(1, $e->torneo->sanciones);
        $this->assertCount(1, $e->plantillaLocal->sanciones);
        $this->assertCount(1, $e->partido->sanciones);
        $this->assertSame(EstadoSancion::Pendiente, $e->torneo->sanciones()->first()->estado);
    }

    public function test_la_tabla_de_posiciones_se_calcula_solo_con_partidos_jugados(): void
    {
        $e = $this->crearEscenario();
        $this->marcarJugado($e->partido, 3, 1);

        // Partido cancelado en otra jornada: no debe contar.
        $jornada2 = $e->torneo->jornadas()->create(['numero' => 2]);
        Partido::create([
            'jornada_id' => $jornada2->id,
            'equipo_local_id' => $e->inscripcionVisitante->id,
            'equipo_visitante_id' => $e->inscripcionLocal->id,
            'estado' => EstadoPartido::Cancelado,
        ]);

        $jugados = $e->torneo->partidos()->jugados()->get();
        $this->assertCount(1, $jugados);

        $puntosLocal = $jugados->sum(fn (Partido $p) => match (true) {
            $p->goles_local > $p->goles_visitante => $e->torneo->puntos_victoria,
            $p->goles_local === $p->goles_visitante => $e->torneo->puntos_empate,
            default => $e->torneo->puntos_derrota,
        });

        $this->assertSame(3, $puntosLocal);
    }
}
