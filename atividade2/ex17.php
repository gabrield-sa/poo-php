<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\SmartLocker;

$locker1 = new SmartLocker("Compartimento 1");
echo "Locker 1\n" . $locker1->resumo();

$locker1->ReceberPacote("Carregador", 8275);
echo "\n\nRecebendo pacote...\n" . $locker1->resumo();

echo "\n\nTestando novo pacote em compartimento ocupado...\n";
$locker1->ReceberPacote("Fone de ouvido", 1111);
echo $locker1->resumo();

echo "\n\nTestando retirada com código incorreto (primeira tentativa)...\n";
$locker1->RetirarPacote(1);
echo $locker1->resumo();

echo "\n\nTestando retirada com código incorreto (segunda tentativa)...\n";
$locker1->RetirarPacote(2);
echo $locker1->resumo();

echo "\n\nTestando retirada com código incorreto (terceira tentativa)...\n";
$locker1->RetirarPacote(3);
echo $locker1->resumo();

echo "\n\nTestando retirada com código correto no compartimento bloqueado...\n";
$locker1->RetirarPacote(8275);
echo $locker1->resumo();

$locker1->desbloquearPacote('admin123');
echo "\n\nDesbloqueando...\n" . $locker1->resumo();

$locker2 = new SmartLocker("Compartimento 2");
echo "\n\nLocker 2\n" . $locker2->resumo();

$locker2->ReceberPacote("Livro", 4321);
echo "\n\nRecebendo pacote...\n" . $locker2->resumo();

$locker2->RetirarPacote(4321);
echo "\n\nRetirando pacote com código correto...\n" . $locker2->resumo();

echo "\n\nTestando compartimento sem nome...";
try {
    $locker3 = new SmartLocker("");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}