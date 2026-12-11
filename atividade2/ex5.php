<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Triangulo;

$triangulo1 = new Triangulo(5, 5, 5);
echo "Classificando triângulo 1:\n" . $triangulo1->classificar();
echo "\nPerímetro do triângulo 1:\n" . $triangulo1->perimetro();

$triangulo2 = new Triangulo(4, 6, 8);
echo "\n\nClassificando triângulo 2:\n" . $triangulo2->classificar();
echo "\nPerímetro do triângulo 2:\n" . $triangulo2->perimetro();

$triangulo3 = new Triangulo(1, 2, 10);
echo "\n\nClassificando triângulo 3:\n" . $triangulo3->classificar();
try {
    echo "\nPerímetro do triângulo 3:\n" . $triangulo3->perimetro();
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}