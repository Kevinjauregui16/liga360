<?php

namespace App\Support;

use Doctrine\Inflector\InflectorFactory;
use Doctrine\Inflector\Rules\Pattern;
use Doctrine\Inflector\Rules\Patterns;
use Doctrine\Inflector\Rules\Ruleset;
use Doctrine\Inflector\Rules\Substitutions;
use Doctrine\Inflector\Rules\Transformation;
use Doctrine\Inflector\Rules\Transformations;
use Illuminate\Support\Pluralizer;

/**
 * Configura Str::singular()/Str::plural() en español.
 *
 * Es necesario porque las tablas y modelos están en español:
 *  - ibex/crud-generator deriva el modelo de la tabla (jugadores -> Jugador).
 *  - Route::resource() deriva el parámetro de la ruta (jugadores/{jugador}).
 *
 * Se agrega la regla "-iones" -> "-ion" para evitar acentos en nombres de
 * clases (sanciones -> Sancion, no "Sanción").
 */
class InflectorEspanol extends Pluralizer
{
    public static function registrar(): void
    {
        static::useLanguage('spanish');

        static::$inflector = InflectorFactory::createForLanguage('spanish')
            ->withSingularRules(new Ruleset(
                new Transformations(new Transformation(new Pattern('/iones$/i'), 'ion')),
                new Patterns,
                new Substitutions,
            ))
            ->build();
    }
}
