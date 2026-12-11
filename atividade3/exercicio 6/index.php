<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Estudante;
use App\Turma;

$turma1 = new Turma("POO-2026-B", 3);
echo "Turma 1 (recém-criada)\n" . $turma1->resumo();

$estudante1 = new Estudante("Gabriel", "2197919", 8.5);
$estudante2 = new Estudante("Maria", "2201543", 5.5);
$estudante3 = new Estudante("João", "2198877", 6);
$estudante4 = new Estudante("Ana", "2203311", 9);

echo "\n\nMatriculando 3 estudantes...\n";
$turma1->matricular($estudante1);
$turma1->matricular($estudante2);
$turma1->matricular($estudante3);
$turma1->consultarEstudantes();
echo "\n" . $turma1->resumo();

echo "\n\nTestando matrícula com turma lotada...\n";
if ($turma1->matricular($estudante4))
    echo "Matrícula realizada!";
else
    echo "Turma lotada ou RA já matriculado!";
echo "\n" . $turma1->resumo();

$turma2 = new Turma("POO-2026-A", 5);
$turma2->matricular($estudante1);

echo "\n\nTestando matrícula com RA repetido (turma 2)...\n";
$estudante5 = new Estudante("Gabriel Clone", "2197919", 7);
if ($turma2->matricular($estudante5))
    echo "Matrícula realizada!";
else
    echo "Turma lotada ou RA já matriculado!";
echo "\n" . $turma2->resumo();

echo "\n\nTestando nota fora do intervalo...";
try {
    $estudante6 = new Estudante("Carlos", "2204455", 11);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando estudante sem nome...";
try {
    $estudante7 = new Estudante("", "2205566", 7);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando turma com capacidade inválida...";
try {
    $turma3 = new Turma("POO-2026-C", 0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
