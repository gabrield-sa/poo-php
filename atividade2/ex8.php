<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\LampadaInteligente;

$lampada1 = new LampadaInteligente("Cozinha");
echo "Lâmpada 1\n" . $lampada1->status();

$lampada1->ligar();
$lampada1->ajustarIntensidade(70);
echo "\n\nLigando e ajustando intensidade...\n" . $lampada1->status();

$lampada1->desligar();
echo "\n\nDesligando...\n" . $lampada1->status();

$lampada2 = new LampadaInteligente("Quarto principal");
echo "\n\nLâmpada 2\n" . $lampada2->status();

$lampada2->ligar();
$lampada2->ajustarIntensidade(30);
echo "\n\nLigando e ajustando intensidade...\n" . $lampada2->status();

echo "\n\nTestando intensidade inválida (200)...\n";
$lampada2->ajustarIntensidade(200);
echo $lampada2->status();

echo "\n\nTestando intensidade inválida (-10)...\n";
$lampada2->ajustarIntensidade(-10);
echo $lampada2->status();

$lampada2->ajustarIntensidade(100);
echo "\n\nAjustando intensidade (no limite)...\n" . $lampada2->status();

echo "\n\nTestando lâmpada sem cômodo...";
try {
    $lampada3 = new LampadaInteligente("");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}