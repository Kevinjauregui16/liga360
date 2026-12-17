<?php

namespace Database\Seeders;

use App\Models\Liga;
use Illuminate\Database\Seeder;

class LigaSeeder extends Seeder
{
    public const SLUG = 'liga-de-prueba';

    public function run(): void
    {
        Liga::firstOrCreate(
            ['slug' => self::SLUG],
            ['nombre' => 'Liga de Prueba (datos de ejemplo)', 'activa' => true],
        );
    }
}
