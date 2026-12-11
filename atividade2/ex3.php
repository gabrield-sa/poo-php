<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\IngressoCinema;

$ingresso1 = new IngressoCinema("Homem-Aranha: Um Novo Dia", 30, false);
echo "Ingresso 1\n" . $ingresso1->resumo();

$ingresso2 = new IngressoCinema("Homem-Aranha: Um Novo Dia", 30, true);
echo "\n\nIngresso 2\n" . $ingresso2->resumo();

echo "\n\nDiferença entre inteira e meia-entrada: " . ($ingresso1->calcularValorFinal() - $ingresso2->calcularValorFinal());

$ingresso1->definirMeiaEntrada(true);
echo "\n\nDefinindo meia-entrada no ingresso 1...\n" . $ingresso1->resumo();

echo "\n\nTestando ingresso com preço zero...";
try {
    $ingresso3 = new IngressoCinema("Homem-Aranha: Um Novo Dia", 0, false);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}