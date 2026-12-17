<?php

namespace App\Models;

use App\Enums\EstadoInscripcion;
use App\Observers\TorneoEquipoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[ObservedBy(TorneoEquipoObserver::class)]
class TorneoEquipo extends Pivot
{
    protected $table = 'torneos_equipos';

    public $incrementing = true;

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'estado' => 'inscrito',
    ];

    protected $fillable = [
        'torneo_id',
        'equipo_id',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'estado' => EstadoInscripcion::class,
        ];
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'torneo_id');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    /**
     * Plantilla del equipo en este torneo (tabla torneos_jugadores).
     */
    public function plantilla(): HasMany
    {
        return $this->hasMany(TorneoJugador::class, 'torneo_equipo_id');
    }

    public function jugadores(): BelongsToMany
    {
        return $this->belongsToMany(Jugador::class, 'torneos_jugadores', 'torneo_equipo_id', 'jugador_id')
            ->using(TorneoJugador::class)
            ->withPivot('id', 'numero_camiseta', 'posicion', 'estado')
            ->withTimestamps();
    }

    public function partidosComoLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    public function partidosComoVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }
}
