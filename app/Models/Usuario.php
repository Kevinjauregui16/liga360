<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Usuario extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $table = 'usuarios';

    /**
     * Columnas de autenticación en español (Laravel usa por defecto
     * "password" y "remember_token").
     */
    protected $authPasswordName = 'contrasena';

    protected $rememberTokenName = 'token_recordar';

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
        'correo',
        'contrasena',
        'telefono',
        'activo',
    ];

    protected $hidden = [
        'contrasena',
        'token_recordar',
    ];

    protected function casts(): array
    {
        return [
            'contrasena' => 'hashed',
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
    public function asignacionesRepresentante(): HasMany
    {
        return $this->hasMany(RepresentanteEquipo::class, 'usuario_id');
    }

    /**
     * Equipos que representa el usuario.
     */
    public function equiposRepresentados(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'representantes_equipos', 'usuario_id', 'equipo_id')
            ->using(RepresentanteEquipo::class)
            ->withPivot('id', 'principal')
            ->withTimestamps();
    }

    /**
     * Contexto de liga para autorización: el superadministrador opera en
     * cualquier liga; el resto sólo dentro de la suya.
     */
    public function perteneceALiga(Liga|int|null $liga): bool
    {
        if ($this->hasRole('superadministrador')) {
            return true;
        }

        $ligaId = $liga instanceof Liga ? $liga->getKey() : $liga;

        return $this->liga_id !== null && $ligaId !== null && (int) $this->liga_id === (int) $ligaId;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo;
    }

    public function routeNotificationForMail(): string
    {
        return $this->correo;
    }
}
