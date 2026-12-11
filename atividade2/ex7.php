<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Semaforo;

$semafaro1 = new Semaforo('Av. Rio Branco com Rua Goiás');
echo $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();

$semafaro1->avancar();
echo "\n\nAvançando...\n" . $semafaro1->estado();