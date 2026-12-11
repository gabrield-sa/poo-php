<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Astronauta;

$astronauta1 = new Astronauta(100, 100, 60);
echo "Astronauta 1\n" . $astronauta1->resumo();

$astronauta1->explorar();
echo "\n\nExplorando...\n" . $astronauta1->resumo();

$astronauta1->explorar();
echo "\n\nExplorando...\n" . $astronauta1->resumo();

$astronauta1->explorar();
echo "\n\nExplorando (oxigênio acabando)...\n" . $astronauta1->resumo();

echo "\n\nTestando exploração sem oxigênio...\n";
$astronauta1->explorar();
echo $astronauta1->resumo();

$astronauta1->utilizarCilindro();
echo "\n\nUtilizando cilindro...\n" . $astronauta1->resumo();

echo "\n\nTestando cilindro com oxigênio cheio...\n";
$astronauta1->utilizarCilindro();
echo $astronauta1->resumo();

$astronauta1->explorar();
echo "\n\nExplorando...\n" . $astronauta1->resumo();

$astronauta1->explorar();
echo "\n\nExplorando...\n" . $astronauta1->resumo();

echo "\n\nTestando exploração sem energia...\n";
$astronauta1->explorar();
echo $astronauta1->resumo();

$astronauta1->descansar();
echo "\n\nDescansando...\n" . $astronauta1->resumo();

$astronauta2 = new Astronauta(20, 100, 40);
echo "\n\nAstronauta 2\n" . $astronauta2->resumo();

$astronauta2->explorar();
echo "\n\nExplorando...\n" . $astronauta2->resumo();

$astronauta2->explorar();
echo "\n\nExplorando (condição crítica)...\n" . $astronauta2->resumo();

echo "\n\nTestando exploração com vida zerada...\n";
$astronauta2->explorar();
echo $astronauta2->resumo();

echo "\n\nTestando descanso com vida zerada...\n";
$astronauta2->descansar();
echo $astronauta2->resumo();

echo "\n\nTestando cilindro com vida zerada...\n";
$astronauta2->utilizarCilindro();
echo $astronauta2->resumo();

$astronauta2->alimentar();
echo "\n\nAlimentando...\n" . $astronauta2->resumo();

$astronauta2->utilizarCilindro();
echo "\n\nUtilizando cilindro...\n" . $astronauta2->resumo();

$astronauta2->explorar();
echo "\n\nExplorando novamente...\n" . $astronauta2->resumo();

echo "\n\nTestando astronauta com vida acima do limite...";
try {
    $astronauta3 = new Astronauta(150, 100, 100);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}