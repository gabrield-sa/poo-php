<?php

namespace App;

use InvalidArgumentException;

class Produto
{
    public function __construct(
        private string $nome,
        private float $preco,
        private string $codigo
    ) {
        if (trim($nome) == '' || trim($codigo) == '') {
            throw new InvalidArgumentException("Nome e codigo não podem ser vazios!");
        }

        if ($preco <= 0) {
            throw new InvalidArgumentException("Preço tem que ser positivo!");
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    
    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }
}
