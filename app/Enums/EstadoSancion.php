<?php

namespace App\Enums;

enum EstadoSancion: string
{
    case Pendiente = 'pendiente';
    case Cumplida = 'cumplida';
    case Cancelada = 'cancelada';
}
