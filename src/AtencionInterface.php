<?php
// src/AtencionInterface.php
declare(strict_types=1);

interface AtencionInterface
{
    public function asignar(Ticket $ticket): void;

    public function resolver(Ticket $ticket, string $diagnostico): void;
}