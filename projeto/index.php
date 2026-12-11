<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Personagens\Guerreiro;
use App\Personagens\Mago;

$guerreiro = new Guerreiro('Thor', 'Martelo');

echo $guerreiro->apresentar() . PHP_EOL;
echo $guerreiro->atacar() . PHP_EOL;

echo 'Energia do thor: ' . $guerreiro->getEnergia() . PHP_EOL;

$mago = new Mago('Merlin', 'Natureza');

echo PHP_EOL . $mago->apresentar() . PHP_EOL;
echo $mago->atacar() . PHP_EOL;

echo 'Energia do merlin: ' . $mago->getEnergia() . PHP_EOL; 