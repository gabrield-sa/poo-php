<?php

namespace App;

use InvalidArgumentException;

class LampadaInteligente
{
    private bool $ligada = false;
    private int $intensidade = 50;

    public function __construct(
        public string $comodo
    ) {
        if (trim($comodo) == '')
            throw new InvalidArgumentException('Comodo não pode ser vazio!');
    }

    public function ligar(): void
    {
        $this->ligada = true;
    }

    public function desligar(): void
    {
        $this->ligada = false;
    }

    public function ajustarIntensidade(int $valor): bool
    {
        if ($valor < 0 || $valor > 100)
            return false;

        $this->intensidade = $valor;
        return true;
    }

    public function status(): string
    {
        if ($this->ligada == true)
            return "Cômodo: {$this->comodo}\nEstado: ligado\nIntensidade: {$this->intensidade}";

        return "Cômodo: {$this->comodo}\nEstado: desligado\nIntensidade: {$this->intensidade}";
    }
}