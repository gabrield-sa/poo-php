<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Atividade;
use App\Acompanhamento;
use App\Estudante;

$acompanhamento1 = new Acompanhamento("Programação Orientada a Objetos", 80);
$estudante1 = new Estudante("Gabriel", "2197919", $acompanhamento1);
echo "Estudante 1 (sem atividades)\n" . $estudante1->resumo() . "\n";
$estudante1->consultarAtividades();

$atividade1 = new Atividade("Prova 1", 10);
$atividade2 = new Atividade("Trabalho em grupo", 5);
$atividade3 = new Atividade("Lista de exercícios", 2);

$estudante1->adicionarAtividade($atividade1);
$estudante1->adicionarAtividade($atividade2);
$estudante1->adicionarAtividade($atividade3);

echo "\nAdicionando 3 atividades (nenhuma avaliada)...\n";
$estudante1->consultarAtividades();
echo "\n" . $estudante1->resumo();

echo "\n\nAtividades ainda não avaliadas:\n";
$estudante1->consultarNaoAvaliadas();

echo "\nRegistrando nota 8 na 'Prova 1'...\n";
if ($estudante1->registrarNota("Prova 1", 8))
    echo "Nota registrada!";
else
    echo "Não foi possível registrar a nota!";

echo "\n\nRegistrando nota 4 no 'Trabalho em grupo'...\n";
if ($estudante1->registrarNota("Trabalho em grupo", 4))
    echo "Nota registrada!";
else
    echo "Não foi possível registrar a nota!";

echo "\n\n";
$estudante1->consultarAtividades();
echo "\n" . $estudante1->resumo();

echo "\n\nAtividades ainda não avaliadas:\n";
$estudante1->consultarNaoAvaliadas();

echo "\nTestando nota acima do valor máximo...\n";
if ($estudante1->registrarNota("Lista de exercícios", 3))
    echo "Nota registrada!";
else
    echo "Nota inválida!";

echo "\n\nTestando nota negativa...\n";
if ($estudante1->registrarNota("Lista de exercícios", -1))
    echo "Nota registrada!";
else
    echo "Nota inválida!";

echo "\n\nTestando nota em atividade inexistente...\n";
if ($estudante1->registrarNota("Prova Final", 5))
    echo "Nota registrada!";
else
    echo "Atividade não encontrada ou nota inválida!";

echo "\n\nTestando atividade com título duplicado...\n";
$atividade4 = new Atividade("Prova 1", 10);
if ($estudante1->adicionarAtividade($atividade4))
    echo "Atividade adicionada!";
else
    echo "Já existe uma atividade com esse título!";

echo "\n\nTestando atividade com valor máximo inválido...";
try {
    $atividade5 = new Atividade("Seminário", 0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando atividade sem título...";
try {
    $atividade6 = new Atividade("", 5);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando estudante sem nome...";
try {
    $estudante2 = new Estudante("", "2201543", new Acompanhamento("POO", 80));
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando acompanhamento com carga horária inválida...";
try {
    $acompanhamento2 = new Acompanhamento("POO", 0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
