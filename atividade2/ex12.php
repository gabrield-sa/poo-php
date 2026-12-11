<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Hidrometro;

$hidrometro1 = new Hidrometro("Hidrômetro 001", 1500);
echo "Hidrômetro 1\n" . $hidrometro1->resumo();

$hidrometro1->registrarLeitura(1550);
echo "\n\nRegistrando leitura 1550...\n" . $hidrometro1->resumo();

$hidrometro1->registrarLeitura(1600);
echo "\n\nRegistrando leitura 1600...\n" . $hidrometro1->resumo();

$hidrometro1->registrarLeitura(1680);
echo "\n\nRegistrando leitura 1680...\n" . $hidrometro1->resumo();

echo "\n\nTestando leitura inválida (1650, menor que a atual)...\n";
$hidrometro1->registrarLeitura(1650);
echo $hidrometro1->resumo();