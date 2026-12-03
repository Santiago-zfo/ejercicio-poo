<?php
// src/Usuario.php
declare(strict_types=1);

final class Usuario
{
    public function __construct(
        private readonly int $id,
        private readonly string $nombre,
        private readonly string $area
    ) {
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getArea(): string { return $this->area; }
}