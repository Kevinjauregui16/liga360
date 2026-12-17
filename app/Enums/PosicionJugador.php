<?php

namespace App\Enums;

enum PosicionJugador: string
{
    case Portero = 'portero';
    case Defensa = 'defensa';
    case Mediocampista = 'mediocampista';
    case Delantero = 'delantero';
}
