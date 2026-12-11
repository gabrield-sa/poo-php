<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\DroneInspecao;

$drone1 = new DroneInspecao("DJI Inspector X1");
echo "Drone 1\n" . $drone1->status();

$drone1->decolar();
echo "\n\nDecolando...\n" . $drone1->status();

$drone1->voar(17);
echo "\n\nVoando 17 km...\n" . $drone1->status();

$drone1->pousar();
echo "\n\nPousando...\n" . $drone1->status();

echo "\n\nTestando decolagem com pouca bateria...\n";
$drone1->decolar();
echo $drone1->status();

$drone1->recarregar(70);
echo "\n\nRecarregando 70%...\n" . $drone1->status();

$drone1->decolar();
echo "\n\nDecolando novamente...\n" . $drone1->status();

$drone1->voar(5);
echo "\n\nVoando 5 km (voo válido)...\n" . $drone1->status();

echo "\n\nTestando voo com distância maior que a bateria permite...\n";
$drone1->voar(15);
echo $drone1->status();

$drone1->recarregar(90);
echo "\n\nRecarregando 90%...\n" . $drone1->status();

echo "\n\nTestando recarga acima do limite...\n";
$drone1->recarregar(30);
echo $drone1->status();

$drone1->pousar();
echo "\n\nPousando...\n" . $drone1->status();