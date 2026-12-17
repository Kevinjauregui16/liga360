<?php

namespace App\Models;

use App\Observers\EquipoJugadorObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[ObservedBy(EquipoJugadorObserver::class)]
class EquipoJugador extends Pivot
{
    protected $table = 'equipos_jugadores';

    public $incrementing = true;

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'activo' => true,
    ];

    protected $fillable = [
        'equipo_id',
        'jugador_id',
        'fecha_ingreso',
        'fecha_baja',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
            'fecha_baja' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class, 'jugador_id');
    }
}
