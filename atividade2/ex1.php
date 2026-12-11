<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Retangulo;

$retangulo1 = new Retangulo(30, 20);
echo "Retângulo 1\nÁrea: " . $retangulo1->area();
echo "\nPerímetro: " . $retangulo1->perimetro();
echo "\nÉ quadrado? " . ($retangulo1->ehQuadrado() ? "Sim" : "Não");

$retangulo2 = new Retangulo(15, 15);
echo "\n\nRetângulo 2\nÁrea: " . $retangulo2->area();
echo "\nPerímetro: " . $retangulo2->perimetro();
echo "\nÉ quadrado? " . ($retangulo2->ehQuadrado() ? "Sim" : "Não");

echo "\n\nTestando retângulo com largura zero...";
try {
    $retangulo3 = new Retangulo(0, 10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}