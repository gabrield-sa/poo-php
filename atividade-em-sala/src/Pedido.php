<?php

namespace App;

use App\Contratos\Preparavel;

class Pedido
{
    private array $produtos = [];

    public function adicionar(Preparavel $produto): void
    {
        $this->produtos[] = $produto;
    }

    public function calcularTotal(): float
    {
        $total = 0;

        foreach ($this->produtos as $produto) {
            $total += $produto->getPreco();
        }

        return $total;
    }

    public function prepararTodos(): array
    {
        $preparos = [];

        foreach ($this->produtos as $produto) {
            $preparos[] = $produto->preparar();
        }

        return $preparos;
    }

    public function getProdutos(): array
    {
        return $this->produtos;
    }
}