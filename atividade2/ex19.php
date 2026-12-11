<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Robo;

$robo1 = new Robo("Titan", 100, 100, 50);
echo "Robô 1\n" . $robo1->status();

$robo1->treinar();
echo "\n\nTreinando...\n" . $robo1->status();

$robo1->combate();
echo "\n\nCombatendo...\n" . $robo1->status();

$robo1->combate();
echo "\n\nCombatendo...\n" . $robo1->status();

echo "\n\nTestando combate sem energia suficiente...\n";
$robo1->combate();
echo $robo1->status();

echo "\n\nTestando treino sem energia suficiente...\n";
$robo1->treinar();
echo $robo1->status();

$robo1->recarregar();
echo "\n\nRecarregando...\n" . $robo1->status();

$robo1->treinar();
echo "\n\nTreinando...\n" . $robo1->status();

$robo1->treinar();
echo "\n\nTreinando...\n" . $robo1->status();

$robo1->treinar();
echo "\n\nTreinando (pontuação no limite)...\n" . $robo1->status();

$robo2 = new Robo("Faísca", 70, 40, 20);
echo "\n\nRobô 2\n" . $robo2->status();

$robo2->combate();
echo "\n\nCombatendo...\n" . $robo2->status();

$robo2->recarregar();
echo "\n\nRecarregando...\n" . $robo2->status();

$robo2->combate();
echo "\n\nCombatendo (integridade no limite)...\n" . $robo2->status();

echo "\n\nTestando combate com integridade zerada...\n";
$robo2->combate();
echo $robo2->status();

echo "\n\nTestando treino com integridade zerada...\n";
$robo2->treinar();
echo $robo2->status();

$robo2->consertar();
echo "\n\nConsertando...\n" . $robo2->status();

$robo2->combate();
echo "\n\nCombatendo...\n" . $robo2->status();

echo "\n\nTestando robô com energia acima do limite...";
try {
    $robo3 = new Robo("Sucata", 150, 100, 50);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}