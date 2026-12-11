<?php

namespace App;

use InvalidArgumentException;

class Ingresso
{
    public function __construct(
        private string $espectador,
        private int $poltrona,
        private float $valor
    ) {
        if (trim($espectador) == '') {
            throw new InvalidArgumentException('O nome do espectador não pode ser vazio!');
        }

        if ($poltrona <= 0) {
            throw new InvalidArgumentException('O número da poltrona deve ser positivo!');
        }

        if ($valor < 0) {
            throw new InvalidArgumentException('O valor pago não pode ser negativo!');
        }
    }

    public function getEspectador(): string
    {
        return $this->espectador;
    }

    public function getPoltrona(): int
    {
        return $this->poltrona;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

    public function resumo(): string
    {
        return "Poltrona - {$this->poltrona} | Espectador - {$this->espectador} | Valor - R\${$this->valor}";
    }
}
