<?php
// src/MesaDeAyuda.php
declare(strict_types=1);

class MesaDeAyuda
{
    /** @var array<string, Ticket> */
    private array $tickets = [];
    private int $consecutivo = 0;

    public function reportar(Usuario $usuario, string $asunto, string $prioridad): Ticket
    {
        $codigo = sprintf('TKT-%03d', $this->consecutivo + 1);
        $ticket = new Ticket($codigo, $usuario, $asunto, $prioridad);
        $this->consecutivo++;
        $this->tickets[$codigo] = $ticket;
        return $ticket;
    }

    public function buscar(string $codigo): Ticket
    {
        return $this->tickets[$codigo]
            ?? throw new TicketException("No existe el ticket $codigo");
    }

    public function cerrar(string $codigo): void
    {
        $this->buscar($codigo)->cerrar();
    }

    /** @return Ticket[] */
    public function listar(): array
    {
        return array_values($this->tickets);
    }
}