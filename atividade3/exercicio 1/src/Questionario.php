<?php

namespace App;

use InvalidArgumentException;

class Questionario
{
    private array $perguntas = [];

    public function __construct(
        private string $titulo
    ) {
        if (trim($titulo) == '') {
            throw new InvalidArgumentException("Titulo não pode ser vazio!");
        }
    }

    public function adicionarPergunta(Pergunta $pergunta): void
    {
        $this->perguntas[] = $pergunta;
    }

    public function consultarPerguntas(): void
    {
        echo "Respotas do questionário - {$this->titulo}\n";

        foreach ($this->perguntas as $pergunta) {
            $cont = 1;
            echo "{$cont} - {$pergunta->getEnunciado()}\n";
            $cont++;
        }
    }

    public function numPerguntas(): int
    {
        $cont = 0;
        foreach ($this->perguntas as $pergunta) {
            $cont++;
        }

        return $cont;
    }
}