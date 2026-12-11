<?php

namespace App;

use InvalidArgumentException;

class CarteiraDigital
{
    private float $gastoHoje = 0;

    public function __construct(
        private string $proprietario,
        private float $saldo,
        private float $limiteDiario
    ) {
        if (trim($proprietario) == '')
            throw new InvalidArgumentException('Nome não pode ser vazio!');

        if ($saldo < 0)
            throw new InvalidArgumentException('Saldo precisa ser maior ou igual a 0!');

        if ($limiteDiario <= 0)
            throw new InvalidArgumentException('Limite diário precisa ser positivo!');
    }

    private function validarPagamento(float $valor): void
    {
        if ($valor <= 0 )
            throw new InvalidArgumentException('Apenas valores positivos!');
        
        if ($valor > $this->saldo)
            throw new InvalidArgumentException('Valor maior do que o saldo!');

        if (($valor + $this->gastoHoje) > $this->limiteDiario)
            throw new InvalidArgumentException('Limite diário excedido!');
    }    
    
    public function receber(float $valor): void
    {
        if ($valor <= 0)
            throw new InvalidArgumentException('Apenas valores positivos!');

        $this->saldo += $valor;
    }

    public function pagarPix(float $valor): void
    {
        $this->validarPagamento($valor);
        
        $this->saldo -= $valor;
        $this->gastoHoje += $valor;
    }

    public function iniciarNovoDia(): void
    {
        $this->gastoHoje = 0;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    public function consultarLimiteDisponivel(): float
    {
        return $this->limiteDiario - $this->gastoHoje;
    }

    public function resumo(): string
    {
        return "Saldo Disponível: {$this->saldo}\nLimite Diário: {$this->limiteDiario}\nGasto Hoje: {$this->gastoHoje}\nLimite Disponível: {$this->consultarLimiteDisponivel()}";
    }
}