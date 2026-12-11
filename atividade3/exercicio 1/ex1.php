<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Pergunta;
use App\Questionario;

$pergunta1 = new Pergunta('?', 'Sim');
$pergunta2 = new Pergunta('?', 'b');

$questianario1 = new Questionario('Pedro');
$questianario1->adicionarPergunta($pergunta1);
$questianario1->adicionarPergunta($pergunta2);
$questianario1->consultarPerguntas();