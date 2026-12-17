<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jugador extends Model
{
    use HasFactory;

    protected $table = 'jugadores';

    protected $fillable = [
        'liga_id',
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'fotografia',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function liga(): BelongsTo
    {
        return $this->belongsTo(Liga::class, 'liga_id');
    }

    /**
     * Historial de pertenencia a equipos (tabla equipos_jugadores).
     */
    public function historialEquipos(): HasMany
    {
        return $this->hasMany(EquipoJugador::class, 'jugador_id');
    }

    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'equipos_jugadores', 'jugador_id', 'equipo_id')
            ->using(EquipoJugador::class)
            ->withPivot('id', 'fecha_ingreso', 'fecha_baja', 'activo')
            ->withTimestamps();
    }

    /**
     * Participaciones del jugador en plantillas de torneos.
     */
    public function participacionesTorneos(): HasMany
    {
        return $this->hasMany(TorneoJugador::class, 'jugador_id');
    }
}
