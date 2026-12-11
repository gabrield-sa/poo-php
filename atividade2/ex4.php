<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\CronometroTreino;

$cronometro1 = new CronometroTreino("Corrida");
echo "Cronômetro 1 ({$cronometro1->atividade})\n" . $cronometro1->formatarTempo();

$cronometro1->adicionarTempo(40);
echo "\n\nAdicionando 40 segundos...\n" . $cronometro1->formatarTempo();

$cronometro1->adicionarTempo(80);
echo "\n\nAdicionando 80 segundos...\n" . $cronometro1->formatarTempo();

echo "\n\nTestando tempo negativo (-30 segundos)...\n";
$cronometro1->adicionarTempo(-30);
echo $cronometro1->formatarTempo();

$cronometro1->adicionarTempo(3700);
echo "\n\nAdicionando 3700 segundos...\n" . $cronometro1->formatarTempo();
echo "\nTotal em minutos: " . round($cronometro1->totalMinutos(), 2);

$cronometro1->zerar();
echo "\n\nZerando...\n" . $cronometro1->formatarTempo();

echo "\n\nTestando cronômetro sem atividade...";
try {
    $cronometro2 = new CronometroTreino("");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}