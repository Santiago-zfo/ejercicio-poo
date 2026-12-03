<?php
// index.php
declare(strict_types=1);
header('Content-Type: text/plain; charset=utf-8');

foreach (['TicketException', 'Estado', 'Prioridad', 'Usuario',
          'AtencionInterface', 'Tecnico', 'Ticket', 'MesaDeAyuda'] as $clase) {
   require_once __DIR__ . "/src/$clase.php";
}

function intentar(string $caso, callable $accion): void
{
    try {
        $accion();
        echo "OK    - $caso\n";
    } catch (TicketException $e) {
        echo "ERROR - $caso: {$e->getMessage()}\n";
    }
}

$mesa = new MesaDeAyuda();
$ana  = new Usuario(1, 'Ana Pérez', 'Contabilidad');
$luis = new Tecnico(10, 'Luis Gómez', 'Redes');

$t1 = $mesa->reportar($ana, 'No hay internet en la oficina', Prioridad::ALTA);

intentar('Cerrar sin resolver',  fn() => $mesa->cerrar($t1->getCodigo()));
intentar('Resolver sin técnico', fn() => $t1->resolver('x'));
intentar('Asunto vacío',         fn() => $mesa->reportar($ana, '   ', Prioridad::BAJA));

$luis->asignar($t1);
intentar('Resolver sin solución', fn() => $luis->resolver($t1, ''));

$luis->resolver($t1, 'Se reemplazó el switch del piso 2');
$mesa->cerrar($t1->getCodigo());
intentar('Asignar a ticket cerrado', fn() => $luis->asignar($t1));

foreach ($mesa->listar() as $ticket) {
    echo $ticket, "\n";
}