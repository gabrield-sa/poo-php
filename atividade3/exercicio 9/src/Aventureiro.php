<?php

namespace App;

use InvalidArgumentException;

class Aventureiro
{
    private Mochila $mochila;

    public function __construct(
        private string $nome,
        private int $vida,
        float $capacidadeMochila
    ) {
        if (trim($nome) == '') {
            throw new InvalidArgumentException('O nome do aventureiro não pode ser vazio!');
        }

        if ($vida < 0) {
            throw new InvalidArgumentException('Os pontos de vida não podem ser negativos!');
        }

        $this->mochila = new Mochila($capacidadeMochila);
    }

    public function coletar(Equipamento $equipamento): bool
    {
        return $this->mochila->adicionar($equipamento);
    }

    public function descartar(string $nome): bool
    {
        return $this->mochila->remover($nome);
    }

    public function consultarEquipamentos(): void
    {
        $this->mochila->consultarEquipamentos();
    }

    public function pesoOcupado(): float
    {
        return $this->mochila->pesoOcupado();
    }

    public function espacoRestante(): float
    {
        return $this->mochila->espacoRestante();
    }

    public function valorTotal(): float
    {
        return $this->mochila->valorTotal();
    }

    public function status(): string
    {
        return "Aventureiro: {$this->nome}\nVida: {$this->vida}\nPeso ocupado: {$this->pesoOcupado()}kg\nEspaço restante: {$this->espacoRestante()}kg\nValor total: {$this->valorTotal()} moedas";
    }
}
