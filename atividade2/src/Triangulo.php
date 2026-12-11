<?php

namespace App;

use InvalidArgumentException;

class Triangulo
{
    public function __construct(
        private float $ladoA,
        private float $ladoB,
        private float $ladoC
    ) {
        if ($ladoA <= 0 || $ladoB <= 0 || $ladoC <= 0)
            throw new InvalidArgumentException('Todos os lados devem ser maiores que zero!');
    }

    public function ehValido(): bool
    {
        if ($this->ladoA < $this->ladoB + $this->ladoC && $this->ladoB < $this->ladoA + $this->ladoC && $this->ladoC < $this->ladoA + $this->ladoB)
            return true;
        return false;
    }

    public function classificar(): string
    {
        if ($this->ehValido() === false)
            return "Inválido";
        elseif ($this->ladoA == $this->ladoB && $this->ladoB == $this->ladoC)
            return "Equilátero";
        elseif ($this->ladoA == $this->ladoB || $this->ladoA == $this->ladoC || $this->ladoB == $this->ladoC)
            return "Isósceles";
        return "Escaleno";
    }

    public function perimetro(): float
    {
        if ($this->ehValido() == false)
            throw new InvalidArgumentException('Triângulo inválido!');

        return $this->ladoA + $this->ladoB + $this->ladoC;
    }
}