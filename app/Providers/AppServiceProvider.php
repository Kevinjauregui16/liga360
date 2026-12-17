<?php

namespace App\Providers;

use App\Models\Usuario;
use App\Support\InflectorEspanol;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        InflectorEspanol::registrar();
    }

    public function boot(): void
    {
        // El superadministrador supera cualquier verificación de permisos.
        // Devolver null (no false) deja que el resto de usuarios se evalúe normalmente.
        Gate::before(fn (Usuario $usuario) => $usuario->hasRole('superadministrador') ? true : null);

        // Etapa actual: Sanctum autentica sólo por sesión (cookies, SPA/Blade).
        // Se ignoran los Bearer tokens porque aún no existe personal_access_tokens.
        // Para habilitar tokens: eliminar esta línea, publicar la migración de
        // Sanctum y agregar el trait HasApiTokens al modelo Usuario.
        Sanctum::getAccessTokenFromRequestUsing(fn () => null);
    }
}
