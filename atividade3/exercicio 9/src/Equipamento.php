<?php

namespace App;

use InvalidArgumentException;

class Equipamento
{
    public function __construct(
        private string $nome,
        private float $peso,
        private float $valor
    ) {
        if (trim($nome) == '') {
            throw new InvalidArgumentException('O nome do equipamento não pode ser vazio!');
        }

        if ($peso < 0 || $valor < 0) {
            throw new InvalidArgumentException('Peso e valor não podem ser negativos!');
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

    public function resumo(): string
    {
        return "Equipamento - {$this->nome} | Peso - {$this->peso}kg | Valor - {$this->valor} moedas";
    }
}
