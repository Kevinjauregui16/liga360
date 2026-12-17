<?php

namespace Database\Factories;

use App\Enums\EstadoTorneo;
use App\Enums\FormatoTorneo;
use App\Models\Liga;
use App\Models\Torneo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Torneo>
 */
class TorneoFactory extends Factory
{
    protected $model = Torneo::class;

    public function definition(): array
    {
        return [
            'liga_id' => Liga::factory(),
            'nombre' => 'Torneo '.fake()->unique()->numberBetween(1000, 99999),
            'fecha_inicio' => now()->toDateString(),
            'formato' => FormatoTorneo::Liga,
            'estado' => EstadoTorneo::Configuracion,
        ];
    }
}
