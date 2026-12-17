<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| API de Liga360 (prefijo /api). Protegida con Sanctum usando la sesión web.
| Los endpoints de cada módulo se agregarán en etapas posteriores dentro de
| este grupo y se autorizarán con los permisos de Spatie (middleware "can:").
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/usuario', fn (Request $request) => $request->user()->only('id', 'liga_id', 'nombre', 'correo'))
        ->name('api.usuario');
});
