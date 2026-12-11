<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\PersonagemRPG;

$personagem1 = new PersonagemRPG("Carlos", "Guerreiro");
echo "Personagem 1\n" . $personagem1->status();

$personagem1->receberDano(30);
echo "\n\nRecebendo 30 de dano...\n" . $personagem1->status();

$personagem1->curar(15);
echo "\n\nCurando 15 pontos...\n" . $personagem1->status();

$personagem1->usarHabilidade(40);
echo "\n\nUsando habilidade (custo 40)...\n" . $personagem1->status();

echo "\n\nTestando falta de energia (custo 1000)...\n";
$personagem1->usarHabilidade(1000);
echo $personagem1->status();

$personagem1->descansar(50);
echo "\n\nDescansando 50 pontos de energia...\n" . $personagem1->status();

echo "\n\nTestando dano fatal (200 de dano)...\n";
$personagem1->receberDano(200);
echo $personagem1->status();

echo "\n\nTestando habilidade com vida zerada...\n";
$personagem1->usarHabilidade(10);
echo $personagem1->status();