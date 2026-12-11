<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\PlanoInternet;

$plano1 = new PlanoInternet('Gabriel', 10);
echo "\n\nPRIMEIRO PLANO\n" . $plano1->resumo();

echo "\n\nConsumindo 2gb...\n";
$plano1->usarInternet(2);
echo $plano1->resumo();

echo "\n\nConsumindo 5gb...\n";
$plano1->usarInternet(5);
echo $plano1->resumo();

echo "\n\nConsumindo 7gb (Mais do que disponível)...\n";
$plano1->usarInternet(7);
echo $plano1->resumo();

echo "\n\nComprando 10gb de plano...\n";
$plano1->pacoteAdicional(10);
echo $plano1->resumo();

echo "\n\nConsumindo 7gb...\n";
$plano1->usarInternet(7);
echo $plano1->resumo();

$plano2 = new PlanoInternet('Eduardo', 7);
echo "\n\nSEGUNDO PLANO\n" . $plano2->resumo();

echo "\n\nConsumindo 5gb...\n";
$plano2->usarInternet(5);
echo $plano2->resumo();

echo "\n\nConsumindo 2gb...\n";
$plano2->usarInternet(2);
echo $plano2->resumo();

echo "\n\nConsumindo 3gb (Mais do que disponível)...\n";
$plano2->usarInternet(3);
echo $plano2->resumo();

echo "\n\nComprando 15gb de plano...\n";
$plano2->pacoteAdicional(15);
echo $plano2->resumo();

echo "\n\nConsumindo 5gb...\n";
$plano2->usarInternet(5);
echo $plano2->resumo();