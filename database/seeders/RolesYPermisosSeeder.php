<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Roles y permisos iniciales. Es idempotente: puede ejecutarse varias veces
 * y sincroniza los permisos de cada rol con el catálogo de abajo.
 *
 * Los permisos indican QUÉ acción puede realizar un rol. El contexto de liga
 * (y, para representantes, que el equipo sea suyo) se verificará en las
 * policies con Usuario::perteneceALiga() y representantes_equipos.
 */
class RolesYPermisosSeeder extends Seeder
{
    public const GUARD = 'web';

    public const PERMISOS = [
        'ligas.gestionar',
        'usuarios.gestionar',
        'equipos.ver',
        'equipos.crear',
        'equipos.editar',
        'equipos.eliminar',
        'representantes.gestionar',
        'jugadores.ver',
        'jugadores.crear',
        'jugadores.editar',
        'jugadores.eliminar',
        'plantillas.gestionar',
        'torneos.ver',
        'torneos.crear',
        'torneos.editar',
        'torneos.eliminar',
        'inscripciones.gestionar',
        'jornadas.gestionar',
        'partidos.gestionar',
        'resultados.registrar',
        'estadisticas.gestionar',
        'sanciones.gestionar',
    ];

    public const PERMISOS_REPRESENTANTE = [
        'equipos.ver',
        'equipos.editar',
        'jugadores.ver',
        'jugadores.crear',
        'jugadores.editar',
        'jugadores.eliminar',
        'plantillas.gestionar',
        'torneos.ver',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISOS as $permiso) {
            Permission::findOrCreate($permiso, self::GUARD);
        }

        // El superadministrador además supera cualquier verificación vía Gate::before.
        Role::findOrCreate('superadministrador', self::GUARD)
            ->syncPermissions(self::PERMISOS);

        Role::findOrCreate('administrador', self::GUARD)
            ->syncPermissions(array_values(array_diff(self::PERMISOS, ['ligas.gestionar'])));

        Role::findOrCreate('representante', self::GUARD)
            ->syncPermissions(self::PERMISOS_REPRESENTANTE);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
