<?php

namespace App;

use InvalidArgumentException;

abstract class Veiculo
{
    public function __construct(
        private string $codigo,
        private string $modelo,
        private float $diaria
    ) {
        if (trim($codigo) == '') {
            throw new InvalidArgumentException('Codigo não pode ser vazio!');
        };
        
        if (trim($modelo) == '') {
            throw new InvalidArgumentException('Modelo não pode ser vazio!');
        };

        if ($diaria <= 0) {
            throw new InvalidArgumentException('Valor da diária precisa ser positivo!');
        }
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }
    
    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function getDiaria(): float
    {
        return $this->diaria;
    }
        
    abstract protected function calcularValor(int $dias): float;

    final public function cotar(int $dias): float
    {
        if ($dias <= 0) {
            throw new InvalidArgumentException('Quantidade de dias deve ser um inteiro positivo.');
        }

        return $this->calcularValor($dias);
    }

    public function descricao(): string
    {
        return "[{$this->codigo}] {$this->modelo}";
    }
}