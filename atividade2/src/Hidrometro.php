<?php

namespace App;

use InvalidArgumentException;

class Hidrometro
{
    private float $leituraAnterior;

    public function __construct (
        public string $identificacao,
        private float $leituraAtual
    ) {
        if (trim($identificacao) == '')
            throw new InvalidArgumentException('Identificação não pode ser vazia!');
        if ($leituraAtual < 0)
            throw new InvalidArgumentException('Leitura não pode ser negativo!');

        $this->leituraAnterior = $leituraAtual;
    }

    public function registrarLeitura(float $novaLeitura): bool
    {
        if ($novaLeitura < 0)
            return false;        
    
        if ($novaLeitura < $this->leituraAtual)
            return false;

        $this->leituraAnterior = $this->leituraAtual;
        $this->leituraAtual = $novaLeitura;
        return true;
    }

    public function consumoUltimoPeriodo(): float
    {
        return $this->leituraAtual - $this->leituraAnterior;
    }

    public function estimarConta(float $precoPorM3): float
    {
        if ($precoPorM3 <= 0)
            throw new InvalidArgumentException('Preço não pode ser negativo!');        
    
        return $this->consumoUltimoPeriodo() * $precoPorM3;
    }

    public function resumo(): string
    {
        return "Leitura Anterior: {$this->leituraAnterior}\nLeitura Atual: {$this->leituraAtual}\nConsumo: {$this->consumoUltimoPeriodo()}";
    }
}