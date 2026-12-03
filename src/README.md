# Mesa de Ayuda (PHP POO)

Sistema de gestión de tickets de soporte técnico desarrollado con Programación Orientada a Objetos en PHP, con excepciones de dominio propias (`TicketException`).

## Descripción

Los usuarios reportan incidencias con un asunto obligatorio y una prioridad. La mesa de ayuda asigna códigos consecutivos (`TKT-001`, `TKT-002`, ...) y los técnicos atienden y resuelven los tickets.

## Ciclo de vida del ticket

```
Abierto → En atención → Resuelto → Cerrado
```

## Reglas de negocio

- El asunto es obligatorio.
- No se puede asignar técnico a un ticket cerrado.
- No se puede resolver un ticket sin técnico asignado o sin solución.
- No se puede cerrar un ticket que no haya sido resuelto.

Cualquier violación lanza una `TicketException`.

## Estructura del proyecto

```
ejercicio-poo/
├── src/
│   ├── TicketException.php
│   ├── Estado.php
│   ├── Prioridad.php
│   ├── Usuario.php
│   ├── AtencionInterface.php
│   ├── Tecnico.php
│   ├── Ticket.php
│   └── MesaDeAyuda.php
├── index.php
├── .gitignore
└── README.md
```

## Requisitos

- PHP 8.1 o superior

## Ejecución

```bash
git clone https://github.com/Santiago-zfo/ejercicio-poo.git
cd ejercicio-poo
php index.php
```

## Flujo de ramas

- `main`: versión estable.
- `develop`: integración del trabajo del equipo.
- `feature/*`: una rama por integrante y tarea.

## Integrantes

| Integrante | Responsabilidad | Rama |
|---|---|---|
| [Nombre 1] | Base: excepción y enums | `feature/base` |
| [Nombre 2] | Usuario e interfaz | `feature/usuario-interfaz` |
| [Nombre 3] | Técnico | `feature/tecnico` |
| [Nombre 4] | Ticket | `feature/ticket` |
| [Nombre 5] | MesaDeAyuda e index | `feature/mesa-index` |
