<?php

namespace App;

use InvalidArgumentException;

class TermostatoInteligente
{
    public function __construct(
        private int $temperaturaAtual,
        private int $temperaturaAlvo,
        private bool $ligado
    ) {
        if ($temperaturaAlvo < 16 || $temperaturaAlvo > 30) {
            throw new InvalidArgumentException('Temperatura deve estar entre 16 e 30!');
        }
    }

    public function ligar(): void
    {
        $this->ligado = true;
    }

    public function desligar(): void
    {
        $this->ligado = false;
    }

    public function definirTemperaturaAlvo(float $temperatura): void
    {
        if ($temperatura < 16 || $temperatura > 30) {
            throw new InvalidArgumentException('Temperatura deve estar entre 16 e 30!');
        }

        $this->temperaturaAlvo = $temperatura;
    }

    public function atualizarTemperaturaAtual(float $temperatura): void
    {
        if ($temperatura < 16 || $temperatura > 30) {
            throw new InvalidArgumentException('Temperatura deve estar entre 16 e 30!');
        }

        $this->temperaturaAtual = $temperatura;
    }

    public function acaoNecessaria(): string
    {
        if ($this->ligado == false) {
            return "Desligado!";
        }
        elseif ($this->temperaturaAlvo > $this->temperaturaAtual) {
            return "Aquecer!";
        }

        elseif ($this->temperaturaAtual == $this->temperaturaAlvo) {
            return "Manter!";
        }
        else {
            return "Resfriar!";
        }
    }
}