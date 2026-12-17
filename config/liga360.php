<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Administrador inicial (UsuarioAdministradorSeeder)
    |--------------------------------------------------------------------------
    |
    | Credenciales del administrador de la liga de prueba. Define tus valores
    | reales en .env (que no se versiona); los valores por defecto son
    | solo para desarrollo.
    |
    */

    'admin' => [
        'correo' => env('LIGA360_ADMIN_CORREO', 'admin@liga360.test'),
        'contrasena' => env('LIGA360_ADMIN_CONTRASENA', 'password'),
    ],

];
