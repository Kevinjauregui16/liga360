<?php

namespace App\Observers\Concerns;

use Illuminate\Validation\ValidationException;

/**
 * Las reglas de integridad que no pueden expresarse con una restricción SQL
 * sencilla se validan en los observers (evento "saving"). Así se aplican sin
 * importar el punto de entrada: controladores, API, seeders o consola.
 */
trait ValidaReglasDeNegocio
{
    /**
     * @param  array<string, string>  $errores  campo => mensaje
     *
     * @throws ValidationException
     */
    protected function rechazarSiHayErrores(array $errores): void
    {
        if ($errores !== []) {
            throw ValidationException::withMessages($errores);
        }
    }
}
