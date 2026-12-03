<?php
// src/Tecnico.php
declare(strict_types=1);

class Tecnico implements AtencionInterface
{
    public function __construct(
        private readonly int $id,
        private readonly string $nombre,
        private readonly string $especialidad
    ) {
    }

    public function asignar(Ticket $ticket): void
    {
        $ticket->asignarTecnico($this);
    }

    public function resolver(Ticket $ticket, string $diagnostico): void
    {
        if ($ticket->getTecnico() !== $this) {
            throw new TicketException(
                "El ticket {$ticket->getCodigo()} no está asignado al técnico {$this->nombre}"
            );
        }
        $ticket->resolver($diagnostico);
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getEspecialidad(): string { return $this->especialidad; }

    public function __toString(): string
    {
        return "{$this->nombre} ({$this->especialidad})";
    }
}