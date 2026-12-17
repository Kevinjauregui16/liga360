<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Envoltorio de ibex/crud-generator para Liga360.
 *
 * `make:crud` sobrescribe el modelo (y sólo genera el FormRequest si lo
 * sobrescribe). Este comando lo ejecuta con el stack Tailwind, respalda el
 * modelo antes y lo restaura después, conservando relaciones, casts y
 * observers definidos a mano.
 */
class GenerarCrud extends Command
{
    protected $signature = 'liga360:crud
                            {tabla : Tabla en español, p. ej. jugadores}
                            {--route= : Nombre de ruta personalizado}
                            {--force : Sobrescribe el controlador, request y vistas si ya existen}';

    protected $description = 'Genera un CRUD Blade + Tailwind con ibex/crud-generator conservando el modelo existente';

    public function handle(Filesystem $files): int
    {
        $tabla = $this->argument('tabla');

        if (! Schema::hasTable($tabla)) {
            $this->error("La tabla `{$tabla}` no existe. Ejecuta las migraciones primero.");

            return self::FAILURE;
        }

        $modelo = Str::studly(Str::singular($tabla));
        $controlador = app_path("Http/Controllers/{$modelo}Controller.php");

        if ($files->exists($controlador) && ! $this->option('force')) {
            $this->error("{$modelo}Controller ya existe. Usa --force para regenerarlo.");

            return self::FAILURE;
        }

        $rutaModelo = app_path("Models/{$modelo}.php");
        $respaldo = $files->exists($rutaModelo) ? $files->get($rutaModelo) : null;

        try {
            // Artisan::call (y no $this->call) para que --no-interaction se
            // aplique realmente y make:crud no se quede esperando respuestas.
            Artisan::call('make:crud', array_filter([
                'name' => $tabla,
                'stack' => 'tailwind',
                '--route' => $this->option('route'),
                '--no-interaction' => true,
            ]));

            $this->output->write(Artisan::output());
        } finally {
            if ($respaldo !== null) {
                $files->put($rutaModelo, $respaldo);
                $this->info("Modelo {$modelo} conservado sin cambios.");
            }
        }

        return self::SUCCESS;
    }
}
