<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'activo' => true,
    ];

    protected $fillable = [
        'liga_id',
        'nombre',
        'escudo',
        'categoria',
        'descripcion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function liga(): BelongsTo
    {
        return $this->belongsTo(Liga::class, 'liga_id');
    }

    /**
     * Registros de representación (tabla representantes_equipos).
     */
    public function asignacionesRepresentantes(): HasMany
    {
        return $this->hasMany(RepresentanteEquipo::class, 'equipo_id');
    }

    /**
     * Usuarios que representan al equipo.
     */
    public function representantes(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'representantes_equipos', 'equipo_id', 'usuario_id')
            ->using(RepresentanteEquipo::class)
            ->withPivot('id', 'principal')
            ->withTimestamps();
    }

    /**
     * Historial completo de pertenencia (altas y bajas).
     */
    public function historialJugadores(): HasMany
    {
        return $this->hasMany(EquipoJugador::class, 'equipo_id');
    }

    /**
     * Jugadores que han pertenecido al equipo (incluye bajas).
     */
    public function jugadores(): BelongsToMany
    {
        return $this->belongsToMany(Jugador::class, 'equipos_jugadores', 'equipo_id', 'jugador_id')
            ->using(EquipoJugador::class)
            ->withPivot('id', 'fecha_ingreso', 'fecha_baja', 'activo')
            ->withTimestamps();
    }

    /**
     * Plantilla actual del equipo.
     */
    public function jugadoresActivos(): BelongsToMany
    {
        return $this->jugadores()->wherePivot('activo', true);
    }

    /**
     * Inscripciones del equipo en torneos (tabla torneos_equipos).
     */
    public function inscripciones(): HasMany
    {
        return $this->hasMany(TorneoEquipo::class, 'equipo_id');
    }

    public function torneos(): BelongsToMany
    {
        return $this->belongsToMany(Torneo::class, 'torneos_equipos', 'equipo_id', 'torneo_id')
            ->using(TorneoEquipo::class)
            ->withPivot('id', 'estado')
            ->withTimestamps();
    }
}
