<?php

namespace App;

use InvalidArgumentException;

class Mochila
{
    private array $equipamentos = [];

    public function __construct(
        private float $capacidadeMaxima
    ) {
        if ($capacidadeMaxima <= 0) {
            throw new InvalidArgumentException('A capacidade da mochila deve ser positiva!');
        }
    }

    public function adicionar(Equipamento $equipamento): bool
    {
        if ($equipamento->getPeso() > $this->espacoRestante())
            return false;

        $this->equipamentos[] = $equipamento;
        return true;
    }

    public function remover(string $nome): bool
    {
        foreach ($this->equipamentos as $indice => $equipamentoNaMochila) {
            if ($equipamentoNaMochila->getNome() == $nome) {
                unset($this->equipamentos[$indice]);
                $this->equipamentos = array_values($this->equipamentos);
                return true;
            }
        }

        return false;
    }

    public function consultarEquipamentos(): void
    {
        if (count($this->equipamentos) == 0) {
            echo "Mochila vazia!\n";
            return;
        }

        foreach ($this->equipamentos as $equipamento) {
            echo "{$equipamento->resumo()}\n";
        }
    }

    public function pesoOcupado(): float
    {
        $peso = 0;

        foreach ($this->equipamentos as $equipamento) {
            $peso += $equipamento->getPeso();
        }

        return $peso;
    }

    public function espacoRestante(): float
    {
        return $this->capacidadeMaxima - $this->pesoOcupado();
    }

    public function valorTotal(): float
    {
        $total = 0;

        foreach ($this->equipamentos as $equipamento) {
            $total += $equipamento->getValor();
        }

        return $total;
    }
}
