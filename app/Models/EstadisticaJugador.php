<?php

namespace App\Models;

use App\Observers\EstadisticaJugadorObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(EstadisticaJugadorObserver::class)]
class EstadisticaJugador extends Model
{
    protected $table = 'estadisticas_jugadores';

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'goles' => 0,
        'asistencias' => 0,
        'tarjetas_amarillas' => 0,
        'tarjetas_rojas' => 0,
    ];

    protected $fillable = [
        'partido_id',
        'torneo_jugador_id',
        'goles',
        'asistencias',
        'tarjetas_amarillas',
        'tarjetas_rojas',
    ];

    protected function casts(): array
    {
        return [
            'goles' => 'integer',
            'asistencias' => 'integer',
            'tarjetas_amarillas' => 'integer',
            'tarjetas_rojas' => 'integer',
        ];
    }

    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class, 'partido_id');
    }

    public function torneoJugador(): BelongsTo
    {
        return $this->belongsTo(TorneoJugador::class, 'torneo_jugador_id');
    }
}
