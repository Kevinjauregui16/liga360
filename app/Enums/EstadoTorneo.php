<?php

namespace App\Enums;

enum EstadoTorneo: string
{
    case Configuracion = 'configuracion';
    case Inscripciones = 'inscripciones';
    case EnCurso = 'en_curso';
    case Finalizado = 'finalizado';
}
