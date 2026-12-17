<?php

namespace App\Models;

use App\Enums\EstadoPartido;
use App\Observers\PartidoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(PartidoObserver::class)]
class Partido extends Model
{
    protected $table = 'partidos';

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'estado' => 'programado',
    ];

    protected $fillable = [
        'jornada_id',
        'equipo_local_id',
        'equipo_visitante_id',
        'goles_local',
        'goles_visitante',
        'fecha_hora',
        'ubicacion',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'goles_local' => 'integer',
            'goles_visitante' => 'integer',
            'fecha_hora' => 'datetime',
            'estado' => EstadoPartido::class,
        ];
    }

    /**
     * Únicamente los partidos jugados cuentan para la tabla de posiciones
     * y las estadísticas.
     */
    #[Scope]
    protected function jugados(Builder $query): void
    {
        $query->where('estado', EstadoPartido::Jugado);
    }

    public function jornada(): BelongsTo
    {
        return $this->belongsTo(Jornada::class, 'jornada_id');
    }

    public function equipoLocal(): BelongsTo
    {
        return $this->belongsTo(TorneoEquipo::class, 'equipo_local_id');
    }

    public function equipoVisitante(): BelongsTo
    {
        return $this->belongsTo(TorneoEquipo::class, 'equipo_visitante_id');
    }

    public function estadisticas(): HasMany
    {
        return $this->hasMany(EstadisticaJugador::class, 'partido_id');
    }

    public function sanciones(): HasMany
    {
        return $this->hasMany(Sancion::class, 'partido_id');
    }
}
