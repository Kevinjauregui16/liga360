<?php

namespace App\Models;

use App\Observers\RepresentanteEquipoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[ObservedBy(RepresentanteEquipoObserver::class)]
class RepresentanteEquipo extends Pivot
{
    protected $table = 'representantes_equipos';

    public $incrementing = true;

    /**
     * Valores por defecto (iguales a los de la migración) para que el modelo
     * los conozca antes de persistirse.
     */
    protected $attributes = [
        'principal' => false,
    ];

    protected $fillable = [
        'equipo_id',
        'usuario_id',
        'principal',
    ];

    protected function casts(): array
    {
        return [
            'principal' => 'boolean',
        ];
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
