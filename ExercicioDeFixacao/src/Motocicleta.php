<?php

namespace App;

use InvalidArgumentException;
use Override;

class Motocicleta extends Veiculo
{
    public function __construct(
        private int $cilindrada,
        string $codigo,
        string $modelo,
        float $diaria
    ) {
        parent::__construct($codigo, $modelo, $diaria);

        if ($cilindrada <= 0) {
            throw new InvalidArgumentException('Cilindrada deve ser positiva!');
        }
    }

    public function getCilindrada(): int
    {
        return $this->cilindrada;
    }

    #[Override]
    protected function calcularValor(int $dias): float
    {
        return ($this->getDiaria() + 15) * $dias;
    }

    #[Override]
    public function descricao(): string
    {
        return parent::descricao() . " - {$this->cilindrada} cc";
    }
}
