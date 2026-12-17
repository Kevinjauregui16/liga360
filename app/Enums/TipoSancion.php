<?php

namespace App\Enums;

enum TipoSancion: string
{
    case TarjetaRoja = 'tarjeta_roja';
    case AcumulacionAmarillas = 'acumulacion_amarillas';
    case Disciplinaria = 'disciplinaria';
    case Otra = 'otra';
}
