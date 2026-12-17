<?php

namespace App\Models;

use App\Enums\EstadoTorneo;
use App\Enums\FormatoTorneo;
use App\Observers\TorneoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[ObservedBy(TorneoObserver::class)]
class Torneo extends Model
{
    use HasFactory;

    protected $table = 'torneos';

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'formato' => 'liga',
        'puntos_victoria' => 3,
        'puntos_empate' => 1,
        'puntos_derrota' => 0,
        'estado' => 'configuracion',
    ];

    protected $fillable = [
        'liga_id',
        'nombre',
        'slug',
        'token_publico',
        'fecha_inicio',
        'fecha_fin',
        'formato',
        'puntos_victoria',
        'puntos_empate',
        'puntos_derrota',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'formato' => FormatoTorneo::class,
            'estado' => EstadoTorneo::class,
            'puntos_victoria' => 'integer',
            'puntos_empate' => 'integer',
            'puntos_derrota' => 'integer',
        ];
    }

    public function liga(): BelongsTo
    {
        return $this->belongsTo(Liga::class, 'liga_id');
    }

    /**
     * Equipos inscritos (tabla torneos_equipos).
     */
    public function inscripciones(): HasMany
    {
        return $this->hasMany(TorneoEquipo::class, 'torneo_id');
    }

    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'torneos_equipos', 'torneo_id', 'equipo_id')
            ->using(TorneoEquipo::class)
            ->withPivot('id', 'estado')
            ->withTimestamps();
    }

    /**
     * Jugadores registrados en las plantillas de todos los equipos del torneo.
     */
    public function jugadoresInscritos(): HasManyThrough
    {
        return $this->hasManyThrough(TorneoJugador::class, TorneoEquipo::class, 'torneo_id', 'torneo_equipo_id');
    }

    public function jornadas(): HasMany
    {
        return $this->hasMany(Jornada::class, 'torneo_id')->orderBy('numero');
    }

    public function partidos(): HasManyThrough
    {
        return $this->hasManyThrough(Partido::class, Jornada::class, 'torneo_id', 'jornada_id');
    }

    public function sanciones(): HasMany
    {
        return $this->hasMany(Sancion::class, 'torneo_id');
    }
}
