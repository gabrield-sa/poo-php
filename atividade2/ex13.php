<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\MaquinaSnack;

$maquina1 = new MaquinaSnack("Batata Frita", 3.50);
echo "Máquina 1\n" . $maquina1->status();

echo "\n\nTestando compra sem estoque...\n";
$maquina1->comprar();
echo $maquina1->status();

$maquina1->reabastecer(5);
echo "\n\nReabastecendo com 5 unidades...\n" . $maquina1->status();

$maquina1->inserirCredito(2);
echo "\n\nInserindo crédito de 2...\n" . $maquina1->status();

echo "\n\nTestando compra com crédito insuficiente...\n";
$maquina1->comprar();
echo $maquina1->status();

$maquina1->inserirCredito(5);
echo "\n\nInserindo crédito de 5...\n" . $maquina1->status();

echo "\n\nRealizando compra...\n";
$maquina1->comprar();
echo $maquina1->status();

echo "\n\nDevolvendo crédito restante: " . $maquina1->devolverCredito();
echo "\n\n" . $maquina1->status();