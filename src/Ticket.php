<?php
// src/Ticket.php
declare(strict_types=1);

class Ticket
{
    private Estado $estado = Estado::ABIERTO;
    private ?Tecnico $tecnico = null;
    private ?string $solucion = null;
    private readonly string $asunto;

    public function __construct(
        private readonly string $codigo,
        private readonly Usuario $usuario,
        string $asunto,
        private readonly Prioridad $prioridad
    ) {
        $asunto = trim($asunto);
        if ($asunto === '') {
            throw new TicketException('El asunto es obligatorio');
        }
        $this->asunto = $asunto;
    }

    public function asignarTecnico(Tecnico $tecnico): void
    {
        if ($this->estado === Estado::CERRADO) {
            throw new TicketException(
                "No se puede asignar técnico a un ticket cerrado ({$this->codigo})"
            );
        }
        if ($this->estado === Estado::RESUELTO) {
            throw new TicketException(
                "No se puede reasignar un ticket ya resuelto ({$this->codigo})"
            );
        }
        $this->tecnico = $tecnico;
        $this->estado  = Estado::EN_ATENCION;
    }

    public function resolver(string $diagnostico): void
    {
        if ($this->tecnico === null) {
            throw new TicketException(
                "No se puede resolver {$this->codigo} sin técnico asignado"
            );
        }
        if (trim($diagnostico) === '') {
            throw new TicketException(
                "No se puede resolver {$this->codigo} sin una solución"
            );
        }
        if ($this->estado !== Estado::EN_ATENCION) {
            throw new TicketException(
                "El ticket {$this->codigo} no está en atención (estado: {$this->estado->value})"
            );
        }
        $this->solucion = trim($diagnostico);
        $this->estado   = Estado::RESUELTO;
    }

    public function cerrar(): void
    {
        if ($this->estado !== Estado::RESUELTO) {
            throw new TicketException(
                "No se puede cerrar {$this->codigo} porque no ha sido resuelto (estado: {$this->estado->value})"
            );
        }
        $this->estado = Estado::CERRADO;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getUsuario(): Usuario { return $this->usuario; }
    public function getAsunto(): string { return $this->asunto; }
    public function getPrioridad(): Prioridad { return $this->prioridad; }
    public function getEstado(): Estado { return $this->estado; }
    public function getTecnico(): ?Tecnico { return $this->tecnico; }
    public function getSolucion(): ?string { return $this->solucion; }

    public function __toString(): string
    {
        $tecnico = $this->tecnico?->getNombre() ?? '—';
        return sprintf(
            '%s [%s] %s | %s | usuario=%s | técnico=%s',
            $this->codigo,
            $this->estado->value,
            $this->asunto,
            $this->prioridad->value,
            $this->usuario->getNombre(),
            $tecnico
        );
    }
}