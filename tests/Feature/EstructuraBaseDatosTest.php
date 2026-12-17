<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\CreaEscenarioTorneo;
use Tests\TestCase;

/**
 * Restricciones aplicadas por MySQL (insertando con el Query Builder para
 * saltarse los observers y comprobar que la base de datos se defiende sola).
 */
class EstructuraBaseDatosTest extends TestCase
{
    use CreaEscenarioTorneo, RefreshDatabase;

    public function test_existen_todas_las_tablas_del_dominio_con_sus_columnas(): void
    {
        $tablas = [
            'ligas' => ['id', 'nombre', 'slug', 'activa', 'created_at', 'updated_at'],
            'usuarios' => ['id', 'liga_id', 'nombre', 'correo', 'contrasena', 'telefono', 'activo'],
            'equipos' => ['id', 'liga_id', 'nombre', 'escudo', 'categoria', 'descripcion', 'activo'],
            'representantes_equipos' => ['id', 'equipo_id', 'usuario_id', 'principal'],
            'jugadores' => ['id', 'liga_id', 'nombres', 'apellidos', 'fecha_nacimiento', 'fotografia'],
            'equipos_jugadores' => ['id', 'equipo_id', 'jugador_id', 'fecha_ingreso', 'fecha_baja', 'activo'],
            'torneos' => ['id', 'liga_id', 'nombre', 'slug', 'token_publico', 'fecha_inicio', 'fecha_fin', 'formato', 'puntos_victoria', 'puntos_empate', 'puntos_derrota', 'estado'],
            'torneos_equipos' => ['id', 'torneo_id', 'equipo_id', 'estado'],
            'torneos_jugadores' => ['id', 'torneo_equipo_id', 'jugador_id', 'numero_camiseta', 'posicion', 'estado'],
            'jornadas' => ['id', 'torneo_id', 'numero', 'nombre', 'fecha'],
            'partidos' => ['id', 'jornada_id', 'equipo_local_id', 'equipo_visitante_id', 'goles_local', 'goles_visitante', 'fecha_hora', 'ubicacion', 'estado', 'observaciones'],
            'estadisticas_jugadores' => ['id', 'partido_id', 'torneo_jugador_id', 'goles', 'asistencias', 'tarjetas_amarillas', 'tarjetas_rojas'],
            'sanciones' => ['id', 'torneo_id', 'torneo_jugador_id', 'partido_id', 'tipo', 'motivo', 'partidos_suspension', 'partidos_cumplidos', 'estado'],
        ];

        foreach ($tablas as $tabla => $columnas) {
            $this->assertTrue(Schema::hasTable($tabla), "Falta la tabla {$tabla}");
            $this->assertTrue(Schema::hasColumns($tabla, $columnas), "Faltan columnas en {$tabla}");
        }
    }

    public function test_un_equipo_no_puede_inscribirse_dos_veces_al_mismo_torneo(): void
    {
        $e = $this->crearEscenario();

        $this->expectException(QueryException::class);
        DB::table('torneos_equipos')->insert(['torneo_id' => $e->torneo->id, 'equipo_id' => $e->local->id, 'estado' => 'inscrito']);
    }

    public function test_un_jugador_no_puede_duplicarse_en_la_misma_plantilla(): void
    {
        $e = $this->crearEscenario();

        $this->expectException(QueryException::class);
        DB::table('torneos_jugadores')->insert(['torneo_equipo_id' => $e->inscripcionLocal->id, 'jugador_id' => $e->jugadorLocal->id, 'estado' => 'activo']);
    }

    public function test_el_numero_de_jornada_es_unico_por_torneo(): void
    {
        $e = $this->crearEscenario();

        $this->expectException(QueryException::class);
        DB::table('jornadas')->insert(['torneo_id' => $e->torneo->id, 'numero' => 1]);
    }

    public function test_las_estadisticas_son_unicas_por_partido_y_jugador(): void
    {
        $e = $this->crearEscenario();
        $fila = ['partido_id' => $e->partido->id, 'torneo_jugador_id' => $e->plantillaLocal->id];
        DB::table('estadisticas_jugadores')->insert($fila);

        $this->expectException(QueryException::class);
        DB::table('estadisticas_jugadores')->insert($fila);
    }

    public function test_check_impide_que_un_equipo_juegue_contra_si_mismo(): void
    {
        $e = $this->crearEscenario();

        $this->expectException(QueryException::class);
        DB::table('partidos')->insert([
            'jornada_id' => $e->jornada->id,
            'equipo_local_id' => $e->inscripcionLocal->id,
            'equipo_visitante_id' => $e->inscripcionLocal->id,
            'estado' => 'programado',
        ]);
    }

    public function test_check_impide_cumplir_mas_partidos_que_la_suspension(): void
    {
        $e = $this->crearEscenario();

        $this->expectException(QueryException::class);
        DB::table('sanciones')->insert([
            'torneo_id' => $e->torneo->id,
            'torneo_jugador_id' => $e->plantillaLocal->id,
            'tipo' => 'tarjeta_roja',
            'motivo' => 'Prueba',
            'partidos_suspension' => 1,
            'partidos_cumplidos' => 2,
        ]);
    }

    public function test_no_se_puede_eliminar_un_equipo_con_historial_en_torneos(): void
    {
        $e = $this->crearEscenario();

        $this->expectException(QueryException::class);
        $e->local->delete();
    }

    public function test_el_correo_del_usuario_es_unico(): void
    {
        DB::table('usuarios')->insert(['nombre' => 'A', 'correo' => 'repetido@liga360.test', 'contrasena' => 'x']);

        $this->expectException(QueryException::class);
        DB::table('usuarios')->insert(['nombre' => 'B', 'correo' => 'repetido@liga360.test', 'contrasena' => 'x']);
    }
}
