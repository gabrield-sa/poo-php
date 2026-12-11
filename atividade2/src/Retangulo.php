<?php

namespace App;

use InvalidArgumentException;

class Retangulo
{
    public function __construct(
        private float $largura,
        private float $altura
    ) {
        if ($largura <= 0 || $altura <= 0)
            throw new InvalidArgumentException('As dimensões devem ser maiores do que 0');
    }

    public function area(): float
    {
        return $this->largura * $this->altura;
    }
    
    public function perimetro(): float
    {
        return 2 * ($this->largura + $this->altura);
    }

    public function ehQuadrado(): bool
    {
        if ($this->largura == $this->altura)
            return true;
        else
            return false;
    }
}