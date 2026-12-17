<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * No se usa WithoutModelEvents: los observers aplican reglas de negocio
     * que también deben respetarse al sembrar datos.
     */
    public function run(): void
    {
        $this->call([
            RolesYPermisosSeeder::class,
            LigaSeeder::class,
            UsuarioAdministradorSeeder::class,
        ]);
    }
}
