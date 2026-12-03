<?php
// src/Prioridad.php
declare(strict_types=1);

final class Prioridad
{
    public const BAJA    = 'Baja';
    public const MEDIA   = 'Media';
    public const ALTA    = 'Alta';
    public const CRITICA = 'Crítica';

    public const VALIDAS = [self::BAJA, self::MEDIA, self::ALTA, self::CRITICA];
}