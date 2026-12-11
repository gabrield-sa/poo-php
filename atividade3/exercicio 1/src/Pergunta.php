<?php

namespace App;

use InvalidArgumentException;

class Pergunta
{
    public function __construct(
        private string $enunciado,
        private string $resposta
    ) {
        if (trim($enunciado) == '' || trim($resposta) == '') {
            throw new InvalidArgumentException("Enunciado ou resposta não podem ser vazios!");
        }
    }

    public function getResposta(): string
    {
        return $this->resposta;
    }

    public function getEnunciado(): string
    {
        return $this->enunciado;
    }
}