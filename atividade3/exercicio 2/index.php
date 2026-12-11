<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Jogador;
use App\Time;

$jogador1 = new Jogador("Neymar", "10", "PE");
$jogador2 = new Jogador("Messi", "11", "PD");
$jogador3 = new Jogador("Alan Patrick", "11", "CA");

$time = new Time("Internacional");

$time->cadastrarJogador($jogador1);
$time->cadastrarJogador($jogador2);
$time->cadastrarJogador($jogador3);

$time->consultarEscalacao();