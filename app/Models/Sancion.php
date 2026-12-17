<?php

namespace App\Models;

use App\Enums\EstadoSancion;
use App\Enums\TipoSancion;
use App\Observers\SancionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(SancionObserver::class)]
class Sancion extends Model
{
    protected $table = 'sanciones';

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'partidos_suspension' => 0,
        'partidos_cumplidos' => 0,
        'estado' => 'pendiente',
    ];

    protected $fillable = [
        'torneo_id',
        'torneo_jugador_id',
        'partido_id',
        'tipo',
        'motivo',
        'partidos_suspension',
        'partidos_cumplidos',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoSancion::class,
            'estado' => EstadoSancion::class,
            'partidos_suspension' => 'integer',
            'partidos_cumplidos' => 'integer',
        ];
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'torneo_id');
    }

    public function torneoJugador(): BelongsTo
    {
        return $this->belongsTo(TorneoJugador::class, 'torneo_jugador_id');
    }

    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class, 'partido_id');
    }
}
