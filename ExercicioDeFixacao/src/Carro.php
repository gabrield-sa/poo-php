<?php

namespace App;

use InvalidArgumentException;
use Override;

class Carro extends Veiculo
{
    public function __construct(
        private int $portas,
        string $codigo,
        string $modelo,
        float $diaria
    ) {
        parent::__construct($codigo, $modelo, $diaria);

        if ($portas <= 0) {
            throw new InvalidArgumentException('Quantidade de portas deve ser positiva!');
        }
    }

    public function getPortas(): int
    {
        return $this->portas;
    }

    #[Override]
    protected function calcularValor(int $dias): float
    {
        return $this->getDiaria() * $dias + 50;
    }

    #[Override]
    public function descricao(): string
    {
        return parent::descricao() . " - {$this->portas} portas";
    }
}