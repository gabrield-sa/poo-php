<?php

namespace App;

use InvalidArgumentException;

class Atividade
{
    private float $nota = 0;
    private bool $avaliada = false;

    public function __construct(
        private string $titulo,
        private float $valorMaximo
    ) {
        if (trim($titulo) == '') {
            throw new InvalidArgumentException('O título da atividade não pode ser vazio!');
        }

        if ($valorMaximo <= 0) {
            throw new InvalidArgumentException('O valor máximo deve ser positivo!');
        }
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getValorMaximo(): float
    {
        return $this->valorMaximo;
    }

    public function getNota(): float
    {
        return $this->nota;
    }

    public function foiAvaliada(): bool
    {
        return $this->avaliada;
    }

    public function registrarNota(float $nota): bool
    {
        if ($nota < 0 || $nota > $this->valorMaximo)
            return false;

        $this->nota = $nota;
        $this->avaliada = true;
        return true;
    }

    public function resumo(): string
    {
        if ($this->avaliada == false)
            return "Atividade - {$this->titulo} | Valor máximo - {$this->valorMaximo} | Nota - Não avaliada";

        return "Atividade - {$this->titulo} | Valor máximo - {$this->valorMaximo} | Nota - {$this->nota}";
    }
}
