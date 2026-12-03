<?php
// src/Prioridad.php
declare(strict_types=1);

enum Prioridad: string
{
    case BAJA    = 'Baja';
    case MEDIA   = 'Media';
    case ALTA    = 'Alta';
    case CRITICA = 'Crítica';
}