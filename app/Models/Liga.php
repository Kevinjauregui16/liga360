<?php

namespace App\Models;

use App\Observers\LigaObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(LigaObserver::class)]
class Liga extends Model
{
    use HasFactory;

    protected $table = 'ligas';

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'activa' => true,
    ];

    protected $fillable = [
        'nombre',
        'slug',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'liga_id');
    }

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'liga_id');
    }

    public function jugadores(): HasMany
    {
        return $this->hasMany(Jugador::class, 'liga_id');
    }

    public function torneos(): HasMany
    {
        return $this->hasMany(Torneo::class, 'liga_id');
    }
}
