<?php

namespace App\Observers;

use App\Models\Equipo;
use App\Models\RepresentanteEquipo;
use App\Models\Usuario;
use App\Observers\Concerns\ValidaReglasDeNegocio;

class RepresentanteEquipoObserver
{
    use ValidaReglasDeNegocio;

    public function saving(RepresentanteEquipo $representante): void
    {
        $errores = [];

        $equipo = Equipo::find($representante->equipo_id);
        $usuario = Usuario::find($representante->usuario_id);

        if ($equipo && $usuario && (int) $usuario->liga_id !== (int) $equipo->liga_id) {
            $errores['usuario_id'] = 'El representante debe pertenecer a la misma liga que el equipo.';
        }

        if ($representante->principal) {
            $otroPrincipal = RepresentanteEquipo::where('equipo_id', $representante->equipo_id)
                ->where('principal', true)
                ->when($representante->exists, fn ($q) => $q->whereKeyNot($representante->getKey()))
                ->exists();

            if ($otroPrincipal) {
                $errores['principal'] = 'El equipo ya tiene un representante principal.';
            }
        }

        $this->rechazarSiHayErrores($errores);
    }
}
