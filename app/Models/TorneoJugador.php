<?php

namespace App\Models;

use App\Enums\EstadoJugadorTorneo;
use App\Enums\PosicionJugador;
use App\Observers\TorneoJugadorObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[ObservedBy(TorneoJugadorObserver::class)]
class TorneoJugador extends Pivot
{
    protected $table = 'torneos_jugadores';

    public $incrementing = true;

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'estado' => 'activo',
    ];

    protected $fillable = [
        'torneo_equipo_id',
        'jugador_id',
        'numero_camiseta',
        'posicion',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'numero_camiseta' => 'integer',
            'posicion' => PosicionJugador::class,
            'estado' => EstadoJugadorTorneo::class,
        ];
    }

    public function torneoEquipo(): BelongsTo
    {
        return $this->belongsTo(TorneoEquipo::class, 'torneo_equipo_id');
    }

    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class, 'jugador_id');
    }

    public function estadisticas(): HasMany
    {
        return $this->hasMany(EstadisticaJugador::class, 'torneo_jugador_id');
    }

    public function sanciones(): HasMany
    {
        return $this->hasMany(Sancion::class, 'torneo_jugador_id');
    }
}
