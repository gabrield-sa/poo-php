<?php

namespace App;

use InvalidArgumentException;

class IngressoCinema
{
    
    public function __construct(
        public string $filme,
        private float $precoBase,
        private bool $meiaEntrada
    ) {
        if (trim($filme) == '')
            throw new InvalidArgumentException('Filme não pode ser vazio');
        
        if ($precoBase <= 0)
            throw new InvalidArgumentException('Preço base deve ser maior do que 0!');
    }

    public function calcularValorFinal(): float
    {
        if ($this->meiaEntrada)
            return $this->precoBase / 2;
            
        return $this->precoBase;
    }

    public function definirMeiaEntrada(bool $possuiDireito): void
    {
        $this->meiaEntrada = $possuiDireito;
    }

    public function resumo(): string
    {
        if ($this->meiaEntrada)
            return "Filme: {$this->filme}\nTipo do ingresso: Meia entrada\nValor Final: {$this->calcularValorFinal()}";

        return "Filme: {$this->filme}\nTipo do ingresso: Inteira\nValor Final: {$this->calcularValorFinal()}";
    }
}