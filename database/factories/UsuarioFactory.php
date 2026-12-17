<?php

namespace Database\Factories;

use App\Models\Liga;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $contrasena;

    public function definition(): array
    {
        return [
            'liga_id' => Liga::factory(),
            'nombre' => fake()->name(),
            'correo' => fake()->unique()->safeEmail(),
            'contrasena' => static::$contrasena ??= Hash::make('password'),
            'telefono' => fake()->optional()->numerify('##########'),
            'activo' => true,
        ];
    }

    public function sinLiga(): static
    {
        return $this->state(fn () => ['liga_id' => null]);
    }
}
