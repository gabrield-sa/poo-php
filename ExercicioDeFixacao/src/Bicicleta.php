<?php

namespace App;

use InvalidArgumentException;
use Override;

class Bicicleta extends Veiculo
{
    public function __construct(
        private string $tipo,
        string $codigo,
        string $modelo,
        float $diaria
    ) {
        parent::__construct($codigo, $modelo, $diaria);

        if ($tipo != 'urbana' && $tipo != 'elétrica') {
            throw new InvalidArgumentException('Tipo da bicicleta deve ser urbana ou elétrica!');
        }
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    #[Override]
    protected function calcularValor(int $dias): float
    {
        $total = $this->getDiaria() * $dias;

        if ($dias >= 7) {
            $total = $total * 0.9;
        }

        return $total;
    }

    #[Override]
    public function descricao(): string
    {
        return parent::descricao() . " - bicicleta {$this->tipo}";
    }
}
