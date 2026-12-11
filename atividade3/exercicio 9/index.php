<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Equipamento;
use App\Aventureiro;

$aventureiro1 = new Aventureiro("Aragorn", 100, 20);
echo "Aventureiro 1\n" . $aventureiro1->status() . "\n";
$aventureiro1->consultarEquipamentos();

$espada = new Equipamento("Espada", 8, 150);
$escudo = new Equipamento("Escudo", 7, 100);
$pocao = new Equipamento("Poção", 1.5, 40);
$armadura = new Equipamento("Armadura", 10, 500);

echo "\nColetando Espada e Escudo...\n";
$aventureiro1->coletar($espada);
$aventureiro1->coletar($escudo);
$aventureiro1->consultarEquipamentos();
echo "\n" . $aventureiro1->status();

echo "\n\nTestando coleta sem espaço (Armadura de 10kg)...\n";
if ($aventureiro1->coletar($armadura))
    echo "Equipamento coletado!";
else
    echo "Sem espaço na mochila!";

echo "\n\nColetando Poção...\n";
if ($aventureiro1->coletar($pocao))
    echo "Equipamento coletado!";
else
    echo "Sem espaço na mochila!";
echo "\n" . $aventureiro1->status();

echo "\n\nDescartando o Escudo...\n";
if ($aventureiro1->descartar("Escudo"))
    echo "Equipamento descartado!";
else
    echo "Equipamento não encontrado!";
echo "\n";
$aventureiro1->consultarEquipamentos();
echo "\n" . $aventureiro1->status();

echo "\n\nTestando descartar equipamento inexistente...\n";
if ($aventureiro1->descartar("Escudo"))
    echo "Equipamento descartado!";
else
    echo "Equipamento não encontrado!";

echo "\n\nColetando Armadura após liberar espaço...\n";
if ($aventureiro1->coletar($armadura))
    echo "Equipamento coletado!";
else
    echo "Sem espaço na mochila!";
echo "\n" . $aventureiro1->status();

$aventureiro2 = new Aventureiro("Legolas", 80, 10);
echo "\n\nAventureiro 2 (mochila individual)\n" . $aventureiro2->status();

echo "\n\nTestando equipamento com peso negativo...";
try {
    $equipamento1 = new Equipamento("Corda", -5, 10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando equipamento com valor negativo...";
try {
    $equipamento2 = new Equipamento("Corda", 5, -10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando aventureiro sem nome...";
try {
    $aventureiro3 = new Aventureiro("", 100, 10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando mochila com capacidade inválida...";
try {
    $aventureiro4 = new Aventureiro("Gimli", 100, 0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
