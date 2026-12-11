<?php

namespace App\Produtos;

use App\Contratos\Preparavel;

class Sanduiche implements Preparavel
{
    public function __construct(
        private string $nome,
        private float $preco,
        private string $recheio
    ) {}

    public function getDescricao(): string
    {
        return "{$this->nome} ({$this->recheio})";
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function preparar(): string
    {
        return "Montando o {$this->nome} com {$this->recheio}.";
    }
}