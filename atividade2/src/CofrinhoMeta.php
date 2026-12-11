<?php

namespace App;

use InvalidArgumentException;

class CofrinhoMeta
{
    public function __construct(
        public string $objetivo,
        private float $saldo,
        private float $meta
    ) {
        if (trim($objetivo) == '')
            throw new InvalidArgumentException('Objetivo não pode ser vazio!');
        if ($saldo < 0)
            throw new InvalidArgumentException('Saldo não pode ser negativo!');
        if ($meta <= 0)
            throw new InvalidArgumentException('Meta deve ser maior do que 0!');
    }

    public function depositar(float $valor): bool
    {
        if ($valor <= 0)
            return false;

        $this->saldo += $valor;
        return true;
    }

    public function retirar(float $valor): bool
    {
        if ($valor <= 0)
            return false;
        
        if ($this->saldo - $valor < 0)
            return false;

        $this->saldo -= $valor;
        return true;
    }

    public function percentualDaMeta(): float
    {
        $porcentagem = ($this->saldo / $this->meta) * 100;

        return $porcentagem;
    }

    public function metaAtingida(): bool
    {
        if ($this->saldo >= $this->meta)
            return true;
        return false;
    }

    public function resumo(): string
    {
        return "Objetivo: {$this->objetivo}\nSaldo: {$this->saldo}\nMeta: {$this->meta}\nProgresso: {$this->percentualDaMeta()}%";
    }
}