<?php

namespace App\Observers;

use App\Models\Equipo;
use App\Models\EquipoJugador;
use App\Models\Jugador;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class EquipoJugadorObserver
{
    use ValidaReglasDeNegocio;

    public function saving(EquipoJugador $registro): void
    {
        $errores = [];

        $equipo = Equipo::find($registro->equipo_id);
        $jugador = Jugador::find($registro->jugador_id);

        if ($equipo && $jugador && (int) $equipo->liga_id !== (int) $jugador->liga_id) {
            $errores['jugador_id'] = 'El jugador y el equipo deben pertenecer a la misma liga.';
        }

        if ($registro->fecha_baja && $registro->fecha_ingreso && $registro->fecha_baja->lt($registro->fecha_ingreso)) {
            $errores['fecha_baja'] = 'La fecha de baja no puede ser anterior a la fecha de ingreso.';
        }

        if ($registro->activo && $registro->fecha_baja) {
            $errores['activo'] = 'Un registro con fecha de baja no puede estar activo.';
        }

        if ($registro->activo) {
            $duplicado = EquipoJugador::where('equipo_id', $registro->equipo_id)
                ->where('jugador_id', $registro->jugador_id)
                ->where('activo', true)
                ->when($registro->exists, fn ($q) => $q->whereKeyNot($registro->getKey()))
                ->exists();

            if ($duplicado) {
                $errores['jugador_id'] = 'El jugador ya pertenece activamente a este equipo.';
            }
        }

        $this->rechazarSiHayErrores($errores);
    }
}
