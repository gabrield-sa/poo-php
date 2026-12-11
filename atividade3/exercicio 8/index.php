<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Ingresso;
use App\Sessao;

$sessao1 = new Sessao("Matrix", 5);
echo "Sessão 1 (recém-criada)\n" . $sessao1->resumo() . "\n";
$sessao1->consultarPoltronasOcupadas();

$ingresso1 = new Ingresso("Gabriel", 1, 30);
$ingresso2 = new Ingresso("Maria", 3, 30);
$ingresso3 = new Ingresso("João", 5, 15.5);

echo "\nVendendo 3 ingressos...\n";
$sessao1->venderIngresso($ingresso1);
$sessao1->venderIngresso($ingresso2);
$sessao1->venderIngresso($ingresso3);
$sessao1->consultarPoltronasOcupadas();
echo "\n" . $sessao1->resumo();

echo "\n\nTestando poltrona já ocupada...\n";
$ingresso4 = new Ingresso("Pedro", 3, 30);
if ($sessao1->venderIngresso($ingresso4))
    echo "Ingresso vendido!";
else
    echo "Poltrona inexistente ou já ocupada!";

echo "\n\nTestando poltrona inexistente...\n";
$ingresso5 = new Ingresso("Ana", 10, 30);
if ($sessao1->venderIngresso($ingresso5))
    echo "Ingresso vendido!";
else
    echo "Poltrona inexistente ou já ocupada!";

echo "\n\nVendendo poltrona livre (2)...\n";
$ingresso6 = new Ingresso("Carlos", 2, 30);
if ($sessao1->venderIngresso($ingresso6))
    echo "Ingresso vendido!";
else
    echo "Poltrona inexistente ou já ocupada!";
echo "\n" . $sessao1->resumo();

echo "\n\nTestando valor negativo...";
try {
    $ingresso7 = new Ingresso("Lucas", 4, -10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando poltrona com número inválido...";
try {
    $ingresso8 = new Ingresso("Lucas", 0, 30);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando espectador sem nome...";
try {
    $ingresso9 = new Ingresso("", 4, 30);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando sessão sem poltronas...";
try {
    $sessao2 = new Sessao("Matrix", 0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
