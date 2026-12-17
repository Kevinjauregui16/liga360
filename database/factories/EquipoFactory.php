<?php

namespace Database\Factories;

use App\Models\Equipo;
use App\Models\Liga;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{
    protected $model = Equipo::class;

    public function definition(): array
    {
        return [
            'liga_id' => Liga::factory(),
            'nombre' => 'Club '.fake()->unique()->lastName(),
            'categoria' => 'Libre',
            'activo' => true,
        ];
    }
}
