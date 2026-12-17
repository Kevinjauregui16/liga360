<?php

namespace Database\Factories;

use App\Models\Jugador;
use App\Models\Liga;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jugador>
 */
class JugadorFactory extends Factory
{
    protected $model = Jugador::class;

    public function definition(): array
    {
        return [
            'liga_id' => Liga::factory(),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName().' '.fake()->lastName(),
            'fecha_nacimiento' => fake()->dateTimeBetween('-35 years', '-16 years')->format('Y-m-d'),
        ];
    }
}
