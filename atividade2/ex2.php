<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Temperatura;

$temperatura1 = new Temperatura(28);
echo "Temperatura 1\n" . $temperatura1->descricao();

$temperatura1->alterar(-50);
echo "\n\nAlterando para -50 °C...\n" . $temperatura1->descricao();

echo "\n\nTestando alteração abaixo do zero absoluto (-500 °C)...\n";
$temperatura1->alterar(-500);
echo $temperatura1->descricao();

echo "\n\nTestando temperatura inicial abaixo do zero absoluto...";
try {
    $temperatura2 = new Temperatura(-300);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}