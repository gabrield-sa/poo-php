<?php

namespace App;

use InvalidArgumentException;

class Retangulo
{
    public function __construct(
        private float $largura,
        private float $altura
    ){
        if ($largura <= 0 || $altura <= 0)
            throw new InvalidArgumentException('Valor não pode ser menor ou igual a zero!');
    }

    public function area(): float
    {
        return $this->largura * $this->altura;
    }
    
    public function perimetro(): float
    {
        return $this->altura * 2 + $this->largura *2;   
    }

    public function ehQuadrado(): bool
    {
        return $this->altura == $this->largura;
    }
    
    public function redimensionar(float $largura, float $altura): void
    {
        if ($largura <= 0 or $altura <= 0)
            throw new InvalidArgumentException('Valor não pode ser menor ou igual a zero!');

        $this->altura = $altura;
        $this->largura = $largura;
    }
    
}