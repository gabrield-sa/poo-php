<?php

namespace App;

use InvalidArgumentException;

class Estudante
{
    public function __construct(
        private string $nome,
        private string $ra,
        private float $notaFinal
    ) {
        if (trim($nome) == '' || trim($ra) == '') {
            throw new InvalidArgumentException('Nome e RA não podem ser vazios!');
        }

        if ($notaFinal < 0 || $notaFinal > 10) {
            throw new InvalidArgumentException('A nota final deve estar entre 0 e 10!');
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getRa(): string
    {
        return $this->ra;
    }

    public function getNotaFinal(): float
    {
        return $this->notaFinal;
    }

    public function resumo(): string
    {
        return "RA - {$this->ra} | Nome - {$this->nome} | Nota final - {$this->notaFinal}";
    }
}
