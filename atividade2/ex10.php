<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\CofrinhoMeta;

$cofrinho1 = new CofrinhoMeta("Viagem para a praia", 0, 1000);
echo "Cofrinho 1\n" . $cofrinho1->resumo();

$cofrinho1->depositar(300);
echo "\n\nDepositando 300...\n" . $cofrinho1->resumo();

$cofrinho1->depositar(-50);
echo "\n\nTestando depósito inválido (-50)...\n" . $cofrinho1->resumo();

$cofrinho1->retirar(100);
echo "\n\nRetirando 100...\n" . $cofrinho1->resumo();

$cofrinho1->retirar(5000);
echo "\n\nTestando retirada inválida (5000)...\n" . $cofrinho1->resumo();

$cofrinho1->depositar(800);
echo "\n\nDepositando 800...\n" . $cofrinho1->resumo();

echo "\n\nMeta atingida? " . ($cofrinho1->metaAtingida() ? "Sim" : "Não");