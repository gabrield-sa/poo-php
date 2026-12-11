<?php

namespace App;

use InvalidArgumentException;

class PlanoInternet
{
    private int $internetUsada = 0;

    public function __construct(
        private string $cliente,
        private int $planoDados
    ) {
        if (trim($cliente) == '')
            throw new InvalidArgumentException('Cliente inválido!');
        if ($planoDados <= 0)
            throw new InvalidArgumentException('Limite de dados inválido!');
    }

    public function usarInternet(int $uso): bool
    {
        if ($uso <= 0)
            return false;

        if ($uso > ($this->planoDados - $this->internetUsada))
            return false;

        $this->internetUsada += $uso;
        return true;
    }

    public function pacoteAdicional(int $valor): bool
    {
        if ($valor <= 0)
            return false;
    
        $this->planoDados += $valor;
        return true;
    }

    public function situacao(): string
    {
        if ($this->internetUsada == $this->planoDados)
            return "Esgotado";

        return "Disponível";
    }
    
    public function resumo(): string
    {
        $saldoRestante = $this->planoDados - $this->internetUsada;
        return "Cliente: {$this->cliente}\nPlano de dados: {$this->planoDados}\nInternet usada: {$this->internetUsada}\nSaldo restante: {$saldoRestante}\nSituação do plano: {$this->situacao()}";
    }

}