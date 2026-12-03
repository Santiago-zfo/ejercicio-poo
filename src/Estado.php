<?php
// src/Estado.php
declare(strict_types=1);

enum Estado: string
{
    case ABIERTO     = 'Abierto';
    case EN_ATENCION = 'En atención';
    case RESUELTO    = 'Resuelto';
    case CERRADO     = 'Cerrado';
}