<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\CartaoTransporte;

$cartao1 = new CartaoTransporte("João Silva", 0, 4.50);
echo "Cartão 1\n" . $cartao1->resumo();

$cartao1->recarregar(20);
echo "\n\nRecarregando 20...\n" . $cartao1->resumo();

$cartao1->embarcar();
echo "\n\nEmbarcando...\n" . $cartao1->resumo();

$cartao1->embarcar();
echo "\n\nEmbarcando...\n" . $cartao1->resumo();

$cartao1->embarcar();
echo "\n\nEmbarcando...\n" . $cartao1->resumo();

$cartao1->embarcar();
echo "\n\nEmbarcando...\n" . $cartao1->resumo();

echo "\n\nTestando embarque sem saldo suficiente...\n";
$cartao1->embarcar();
echo $cartao1->resumo();

echo "\n\nTotal de viagens confirmadas: " . $cartao1->viagensRealizadas();