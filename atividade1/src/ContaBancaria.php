<?php

namespace App;

use InvalidArgumentException;

class ContaBancaria
{
    public function __construct(
        private string $titular,
        private float $saldo
    ){
        if ($saldo < 0) {
            throw new InvalidArgumentException('Saldo deve ser maior ou igual a zero!');       
        }
    }

    public function depositar(float $valor): void
    {
        if ($valor <= 0) {
            throw new InvalidArgumentException('Apenas valores positivos!');
            }
        $this->saldo += $valor;
    }

    public function sacar(float $valor): void
    {
        if ($valor <= 0) {
            throw new InvalidArgumentException('Apenas valores positivos!');
        }
        if ($valor > $this->saldo) {
            throw new InvalidArgumentException('Valor deve ser menor ou igual ao saldo disponível!');
        }

        $this->saldo -= $valor;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    public function resumo(): string
    {
            return "Titular: {$this->titular}\nSaldo: {$this->saldo}";
    }
}