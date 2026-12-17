<?php

namespace Database\Seeders;

use App\Models\Liga;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Usuario administrador de la liga de prueba.
 *
 * Las credenciales se leen de config/liga360.php (variables
 * LIGA360_ADMIN_CORREO y LIGA360_ADMIN_CONTRASENA del .env).
 * Por defecto: admin@liga360.test / password (sólo desarrollo).
 */
class UsuarioAdministradorSeeder extends Seeder
{
    public function run(): void
    {
        $liga = Liga::where('slug', LigaSeeder::SLUG)->firstOrFail();

        $administrador = Usuario::firstOrCreate(
            ['correo' => config('liga360.admin.correo')],
            [
                'liga_id' => $liga->id,
                'nombre' => 'Administrador de Prueba',
                'contrasena' => Hash::make(config('liga360.admin.contrasena')),
                'telefono' => null,
                'activo' => true,
            ],
        );

        $administrador->syncRoles(['administrador']);
    }
}
