<?php

namespace Database\Factories;

use App\Models\Liga;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Liga>
 */
class LigaFactory extends Factory
{
    protected $model = Liga::class;

    public function definition(): array
    {
        $nombre = 'Liga '.fake()->unique()->city();

        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre).'-'.Str::lower(Str::random(4)),
            'activa' => true,
        ];
    }
}
