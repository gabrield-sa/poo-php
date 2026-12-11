<?php

namespace App;

use InvalidArgumentException;

class MaquinaSnack
{
    private int $estoque = 0;
    private float $credito = 0;
    
    public function __construct (
        public string $produto,
        private float $preco
    ) {
        if (trim($produto) == '')
            throw new InvalidArgumentException('Produto não pode ser vazio!');
        if ($preco <= 0)
            throw new InvalidArgumentException('Preço deve ser maior do que 0!');
    }

    public function reabastecer(int $quantidade): bool
    {
        if ($quantidade <= 0)
            return false;

        $this->estoque += $quantidade;
        return true;
    }

    public function inserirCredito(float $valor): bool
    {
        if ($valor <= 0)
            return false;

        $this->credito += $valor;
        return true;
    }

    public function comprar(): bool
    {
        if ($this->estoque <= 0 || $this->credito < $this->preco)
            return false;

        $this->estoque --;
        $this->credito -= $this->preco;
        return true;
    }

    public function devolverCredito(): float
    {
        $valor = $this->credito;
        $this->credito = 0;
        return $valor;
    }

    public function status(): string
    {
        return "Produto: {$this->produto}\nPreço: {$this->preco}\nEstoque: {$this->estoque}\nCrédito: {$this->credito}";
    }
}