<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\TicketEstacionamento;

$ticket1 = new TicketEstacionamento("ABC1234", 0, 10);
echo "Ticket 1\n" . $ticket1->resumo();

$ticket1->registrarSaida(40);
echo "\n\nRegistrando saída (40 minutos)...\n" . $ticket1->resumo();

$ticket2 = new TicketEstacionamento("DEF5678", 0, 10);
$ticket2->registrarSaida(60);
echo "\n\nTicket 2\n" . $ticket2->resumo();

$ticket3 = new TicketEstacionamento("GHI9012", 0, 10);
$ticket3->registrarSaida(125);
echo "\n\nTicket 3\n" . $ticket3->resumo();

echo "\n\nTestando segunda saída (minuto 200)...\n";
$ticket3->registrarSaida(200);
echo $ticket3->resumo();

$ticket4 = new TicketEstacionamento("JKL3456", 100, 10);
echo "\n\nTicket 4\n" . $ticket4->resumo();

echo "\n\nTestando saída antes da entrada (minuto 50)...\n";
$ticket4->registrarSaida(50);
echo $ticket4->resumo();

$ticket4->registrarSaida(160);
echo "\n\nRegistrando saída (minuto 160)...\n" . $ticket4->resumo();

echo "\n\nTestando ticket com tarifa zero...";
try {
    $ticket5 = new TicketEstacionamento("MNO7890", 0, 0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}