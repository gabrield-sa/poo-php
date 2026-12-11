<?php

namespace App;

use InvalidArgumentException;

class Aluno
{
    private array $notas = [];

    public function __construct(
        private string $nome,
        private string $ra,
    ) {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('Nome não pode ser vazio!');
        }
        if (trim($ra) === '') {
            throw new InvalidArgumentException('RA não pode ser vazio!');
        }
    }

    public function adicionarNota(float $nota): void
    {
        if ($nota < 0 || $nota > 10) {
            throw new InvalidArgumentException('Nota não pode ser menor que 0 ou maior que 10!');
        }

        $this->notas[] = $nota;
    }

    public function calcularMedia(): float
    {
        if (count($this->notas) == 0) {
            throw new InvalidArgumentException('Sem notas para calcular a média!');
        }

        return round(array_sum($this->notas) / count($this->notas), 2);
    }

    public function situacao(): string
    {
        $media = $this->calcularMedia();

        if ($media >= 7) {
            return "Aprovado!";
        } 
        elseif ($media >= 5) {
            return "Recuperação!";
        } else {
            return "Reprovado!";
        }
    }

    public function resumo(): string
    {
        return "Aluno: {$this->nome}\nMédia: {$this->calcularMedia()}\nSituação: {$this->situacao()}";
    }
}