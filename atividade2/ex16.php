<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\PacoteEntrega;

$pacote1 = new PacoteEntrega("BR1234", "Rua das Flores, 120");
echo "Pacote 1\n" . $pacote1->statusAtual();

$pacote1->sairParaEntrega();
echo "\n\nSaindo para entrega...\n" . $pacote1->statusAtual();

$pacote1->confirmarEntrega();
echo "\n\nConfirmando entrega...\n" . $pacote1->statusAtual();

echo "\n\nTestando nova saída com pacote entregue...\n";
$pacote1->sairParaEntrega();
echo $pacote1->statusAtual();

$pacote2 = new PacoteEntrega("BR5678", "Av. Brasil, 450");
echo "\n\nPacote 2\n" . $pacote2->statusAtual();

echo "\n\nTestando falha sem tentativa em andamento...\n";
$pacote2->registrarFalha();
echo $pacote2->statusAtual();

$pacote2->sairParaEntrega();
echo "\n\nSaindo para entrega...\n" . $pacote2->statusAtual();

$pacote2->registrarFalha();
echo "\n\nRegistrando falha...\n" . $pacote2->statusAtual();

$pacote2->sairParaEntrega();
echo "\n\nSaindo para entrega...\n" . $pacote2->statusAtual();

$pacote2->registrarFalha();
echo "\n\nRegistrando falha...\n" . $pacote2->statusAtual();

$pacote2->sairParaEntrega();
echo "\n\nSaindo para entrega...\n" . $pacote2->statusAtual();

$pacote2->registrarFalha();
echo "\n\nRegistrando falha (terceira tentativa)...\n" . $pacote2->statusAtual();

echo "\n\nTestando quarta tentativa de entrega...\n";
$pacote2->sairParaEntrega();
echo $pacote2->statusAtual();

echo "\n\nTestando confirmar entrega em devolução...\n";
$pacote2->confirmarEntrega();
echo $pacote2->statusAtual();