<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\BateriaDispositivo;

$bateria1 = new BateriaDispositivo("Smartphone", 50);
echo "Bateria 1\n" . $bateria1->status();

$bateria1->usar(12);
echo "\n\nUsando por 12 minutos...\n" . $bateria1->status();

$bateria1->usar(23);
echo "\n\nUsando por 23 minutos...\n" . $bateria1->status();

echo "\n\nTestando uso que excede a carga disponível (300 minutos)...\n";
$bateria1->usar(300);
echo $bateria1->status();

echo "\n\nTestando uso com carga zerada...\n";
$bateria1->usar(10);
echo $bateria1->status();

$carregado1 = $bateria1->carregar(70);
echo "\n\nCarregando 70%...\n" . $bateria1->status();
echo "\nValor adicionado: {$carregado1}%";

$carregado2 = $bateria1->carregar(50);
echo "\n\nCarregando 50% (acima do limite)...\n" . $bateria1->status();
echo "\nValor adicionado: {$carregado2}%";

$bateria1->usar(425);
echo "\n\nUsando por 425 minutos...\n" . $bateria1->status();
echo "\nBateria crítica? " . ($bateria1->estaCritica() ? "Sim" : "Não");

echo "\n\nTestando bateria com carga acima do limite...";
try {
    $bateria2 = new BateriaDispositivo("Tablet", 150);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}