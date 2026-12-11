<?php

namespace App;

use InvalidArgumentException;

class CartaoTransporte
{
    private int $viagensRealizadas = 0;

    public function __construct (
        public string $titular,
        private float $saldo,
        private float $tarifa
    ) {
        if ($tarifa <= 0)
            throw new InvalidArgumentException('A tarifa deve ser positiva!');
        if (trim($titular) == '')
            throw new InvalidArgumentException('O titular não pode ser vazio!');
        if ($saldo < 0)
            throw new InvalidArgumentException('O saldo não pode ser negativo!');
    }

    public function recarregar(float $valor): bool
    {
        if ($valor <= 0)
            return false;

        $this->saldo += $valor;
        return true;
    }

    public function embarcar(): bool
    {
        if (($this->saldo - $this->tarifa) < 0)
            return false;

        $this->saldo -= $this->tarifa;
        $this->viagensRealizadas ++;
        return true;        
    }

    public function saldoAtual(): float
    {
        return $this->saldo;
    }

    public function viagensRealizadas(): int
    {
        return $this->viagensRealizadas;
    }

    public function resumo(): string
    {
        return "Titular: {$this->titular}\nSaldo: {$this->saldo}\nTarifa: {$this->tarifa}\nViagens: {$this->viagensRealizadas}";
    }
}