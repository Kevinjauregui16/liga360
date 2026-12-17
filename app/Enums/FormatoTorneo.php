<?php

namespace App\Enums;

enum FormatoTorneo: string
{
    case Liga = 'liga';
    case EliminacionDirecta = 'eliminacion_directa';
    case LigaYEliminacion = 'liga_y_eliminacion';
}
