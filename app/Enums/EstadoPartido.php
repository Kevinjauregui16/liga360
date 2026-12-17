<?php

namespace App\Enums;

enum EstadoPartido: string
{
    case Programado = 'programado';
    case Jugado = 'jugado';
    case Aplazado = 'aplazado';
    case Cancelado = 'cancelado';
}
