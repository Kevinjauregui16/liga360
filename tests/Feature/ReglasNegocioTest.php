<?php

namespace Tests\Feature;

use App\Enums\EstadoPartido;
use App\Enums\TipoSancion;
use App\Models\Equipo;
use App\Models\EquipoJugador;
use App\Models\EstadisticaJugador;
use App\Models\Jornada;
use App\Models\Jugador;
use App\Models\Liga;
use App\Models\Partido;
use App\Models\RepresentanteEquipo;
use App\Models\Sancion;
use App\Models\Torneo;
use App\Models\TorneoEquipo;
use App\Models\TorneoJugador;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreaEscenarioTorneo;
use Tests\TestCase;

/**
 * Reglas que no pueden expresarse con una restricción SQL sencilla y se
 * validan en los observers.
 */
class ReglasNegocioTest extends TestCase
{
    use CreaEscenarioTorneo, RefreshDatabase;

    private function assertRechazado(string $campo, callable $accion): void
    {
        try {
            $accion();
            $this->fail("Se esperaba un error de validación en '{$campo}'.");
        } catch (ValidationException $ex) {
            $this->assertArrayHasKey($campo, $ex->errors());
        }
    }

    public function test_local_y_visitante_deben_ser_diferentes(): void
    {
        $e = $this->crearEscenario();

        $this->assertRechazado('equipo_visitante_id', fn () => Partido::create([
            'jornada_id' => $e->jornada->id,
            'equipo_local_id' => $e->inscripcionLocal->id,
            'equipo_visitante_id' => $e->inscripcionLocal->id,
        ]));
    }

    public function test_ambos_equipos_deben_pertenecer_al_torneo_de_la_jornada(): void
    {
        $e = $this->crearEscenario();

        $otroTorneo = Torneo::factory()->for($e->liga)->create();
        $ajeno = TorneoEquipo::create(['torneo_id' => $otroTorneo->id, 'equipo_id' => Equipo::factory()->for($e->liga)->create()->id]);

        $this->assertRechazado('equipo_visitante_id', fn () => Partido::create([
            'jornada_id' => $e->jornada->id,
            'equipo_local_id' => $e->inscripcionLocal->id,
            'equipo_visitante_id' => $ajeno->id,
        ]));
    }

    public function test_solo_un_partido_jugado_tiene_marcador_y_debe_estar_completo(): void
    {
        $e = $this->crearEscenario();

        $this->assertRechazado('estado', fn () => $e->partido->update(['goles_local' => 1, 'goles_visitante' => 0]));
        $this->assertRechazado('goles_local', fn () => $e->partido->fresh()->update(['estado' => EstadoPartido::Jugado]));
    }

    public function test_la_estadistica_debe_ser_de_un_jugador_de_los_equipos_del_partido(): void
    {
        $e = $this->crearEscenario();
        $this->marcarJugado($e->partido, 1, 0);

        $tercero = Equipo::factory()->for($e->liga)->create();
        $this->crearJugadorEnEquipo($tercero);
        $inscripcion = TorneoEquipo::create(['torneo_id' => $e->torneo->id, 'equipo_id' => $tercero->id]);
        $ajeno = TorneoJugador::create([
            'torneo_equipo_id' => $inscripcion->id,
            'jugador_id' => $tercero->historialJugadores()->first()->jugador_id,
        ]);

        $this->assertRechazado('torneo_jugador_id', fn () => EstadisticaJugador::create([
            'partido_id' => $e->partido->id,
            'torneo_jugador_id' => $ajeno->id,
            'goles' => 1,
        ]));
    }

    public function test_no_hay_estadisticas_en_partidos_no_jugados_ni_tarjetas_imposibles(): void
    {
        $e = $this->crearEscenario();

        $this->assertRechazado('partido_id', fn () => EstadisticaJugador::create([
            'partido_id' => $e->partido->id,
            'torneo_jugador_id' => $e->plantillaLocal->id,
        ]));

        $this->marcarJugado($e->partido, 0, 0);

        $this->assertRechazado('tarjetas_amarillas', fn () => EstadisticaJugador::create([
            'partido_id' => $e->partido->id,
            'torneo_jugador_id' => $e->plantillaLocal->id,
            'tarjetas_amarillas' => 3,
        ]));
    }

    public function test_un_jugador_no_puede_estar_en_dos_plantillas_del_mismo_torneo(): void
    {
        $e = $this->crearEscenario();

        // Pertenece a ambos equipos, pero sólo puede jugar el torneo con uno.
        EquipoJugador::create(['equipo_id' => $e->visitante->id, 'jugador_id' => $e->jugadorLocal->id, 'fecha_ingreso' => now()->toDateString()]);

        $this->assertRechazado('jugador_id', fn () => TorneoJugador::create([
            'torneo_equipo_id' => $e->inscripcionVisitante->id,
            'jugador_id' => $e->jugadorLocal->id,
        ]));
    }

    public function test_la_plantilla_solo_admite_jugadores_activos_del_equipo(): void
    {
        $e = $this->crearEscenario();
        $sinEquipo = Jugador::factory()->create(['liga_id' => $e->liga->id]);

        $this->assertRechazado('jugador_id', fn () => TorneoJugador::create([
            'torneo_equipo_id' => $e->inscripcionLocal->id,
            'jugador_id' => $sinEquipo->id,
        ]));
    }

    public function test_no_se_mezclan_entidades_de_ligas_distintas(): void
    {
        $e = $this->crearEscenario();
        $otraLiga = Liga::factory()->create();
        $equipoAjeno = Equipo::factory()->for($otraLiga)->create();

        $this->assertRechazado('equipo_id', fn () => TorneoEquipo::create(['torneo_id' => $e->torneo->id, 'equipo_id' => $equipoAjeno->id]));

        $this->assertRechazado('jugador_id', fn () => EquipoJugador::create([
            'equipo_id' => $e->local->id,
            'jugador_id' => Jugador::factory()->for($otraLiga)->create()->id,
            'fecha_ingreso' => now()->toDateString(),
        ]));

        $this->assertRechazado('usuario_id', fn () => RepresentanteEquipo::create([
            'equipo_id' => $e->local->id,
            'usuario_id' => Usuario::factory()->for($otraLiga)->create()->id,
        ]));
    }

    public function test_reglas_del_historial_de_pertenencia(): void
    {
        $e = $this->crearEscenario();

        $this->assertRechazado('jugador_id', fn () => EquipoJugador::create([
            'equipo_id' => $e->local->id,
            'jugador_id' => $e->jugadorLocal->id,
            'fecha_ingreso' => now()->toDateString(),
        ]));

        $registro = $e->local->historialJugadores()->first();
        $this->assertRechazado('fecha_baja', fn () => $registro->update(['activo' => false, 'fecha_baja' => now()->subYear()->toDateString()]));
        $this->assertRechazado('activo', fn () => $registro->fresh()->update(['fecha_baja' => now()->toDateString()]));
    }

    public function test_solo_un_representante_principal_por_equipo(): void
    {
        $e = $this->crearEscenario();
        [$a, $b] = Usuario::factory()->count(2)->create(['liga_id' => $e->liga->id]);

        RepresentanteEquipo::create(['equipo_id' => $e->local->id, 'usuario_id' => $a->id, 'principal' => true]);

        $this->assertRechazado('principal', fn () => RepresentanteEquipo::create(['equipo_id' => $e->local->id, 'usuario_id' => $b->id, 'principal' => true]));
    }

    public function test_la_sancion_debe_corresponder_al_torneo_y_respetar_partidos_cumplidos(): void
    {
        $e = $this->crearEscenario();
        $otroTorneo = Torneo::factory()->for($e->liga)->create();

        $base = [
            'torneo_jugador_id' => $e->plantillaLocal->id,
            'tipo' => TipoSancion::Disciplinaria,
            'motivo' => 'Prueba',
            'partidos_suspension' => 2,
        ];

        $this->assertRechazado('torneo_jugador_id', fn () => Sancion::create($base + ['torneo_id' => $otroTorneo->id]));

        $jornadaAjena = Jornada::create(['torneo_id' => $otroTorneo->id, 'numero' => 1]);
        $this->assertNotNull($jornadaAjena);
        $this->assertRechazado('partidos_cumplidos', fn () => Sancion::create($base + ['torneo_id' => $e->torneo->id, 'partidos_cumplidos' => 3]));

        $sancion = Sancion::create($base + ['torneo_id' => $e->torneo->id]);
        $sancion->update(['partidos_cumplidos' => 1]);
        $this->assertSame(1, $sancion->fresh()->partidos_cumplidos, 'Se registran partidos cumplidos conservando el historial');
    }

    public function test_el_torneo_genera_slug_y_token_publico_unico(): void
    {
        $liga = Liga::factory()->create();
        $a = Torneo::factory()->for($liga)->create(['nombre' => 'Apertura 2027']);
        $b = Torneo::factory()->for($liga)->create(['nombre' => 'Clausura 2027']);

        $this->assertSame('apertura-2027', $a->slug);
        $this->assertSame(40, strlen($a->token_publico));
        $this->assertNotSame($a->token_publico, $b->token_publico);
    }
}
