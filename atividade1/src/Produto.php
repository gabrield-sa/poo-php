<?php

namespace App;

class Produto
{
    public function __construct(
        public string $nome,
        public string $categoria,
        public string $marca,
        public float $preco
    ) {}

    public function detalhes(): string
    {
        return "Nome: {$this->nome}\nCategoria: {$this->categoria}\nMarca: {$this->marca}\nPreço: {$this->preco}";
    }
}