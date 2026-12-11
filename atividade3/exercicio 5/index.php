<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Missao;
use App\RegistroMissoes;

$registro1 = new RegistroMissoes();
echo "Registro 1 (recém-criado)\n";
$registro1->consultarMissoes();
echo "Moedas de missões concluídas: " . $registro1->totalMoedasConcluidas();

$missao1 = new Missao("Caçar o Dragão", "Derrote o dragão da montanha.", 500);
$missao2 = new Missao("Entregar a Carta", "Leve a carta até a vila vizinha.", 80);
$missao3 = new Missao("Limpar a Caverna", "Elimine os morcegos da caverna.", 150);

$registro1->disponibilizarMissao($missao1);
$registro1->disponibilizarMissao($missao2);
$registro1->disponibilizarMissao($missao3);

echo "\n\nDisponibilizando 3 missões...\n";
$registro1->consultarMissoes();
echo "Moedas de missões concluídas (nenhuma concluída): " . $registro1->totalMoedasConcluidas();

echo "\n\nConcluindo a missão 'Entregar a Carta'...\n";
if ($registro1->concluirMissao("Entregar a Carta"))
    echo "Missão concluída!";
else
    echo "Não foi possível concluir!";

echo "\n\nConcluindo a missão 'Caçar o Dragão'...\n";
if ($registro1->concluirMissao("Caçar o Dragão"))
    echo "Missão concluída!";
else
    echo "Não foi possível concluir!";

echo "\n\nMissões pendentes:\n";
$registro1->consultarPendentes();
echo "\nMoedas de missões concluídas: " . $registro1->totalMoedasConcluidas();

echo "\n\nTestando concluir missão já concluída...\n";
if ($registro1->concluirMissao("Entregar a Carta"))
    echo "Missão concluída!";
else
    echo "Missão já foi concluída!";

echo "\n\nTestando concluir missão inexistente...\n";
if ($registro1->concluirMissao("Missão Fantasma"))
    echo "Missão concluída!";
else
    echo "Missão não encontrada!";

echo "\n\nTestando missão com recompensa negativa...";
try {
    $missao4 = new Missao("Missão Inválida", "Descrição", -10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando missão sem título...";
try {
    $missao5 = new Missao("", "Descrição", 10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
