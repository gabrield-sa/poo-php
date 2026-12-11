<?php

namespace App;

use InvalidArgumentException;

class TicketEstacionamento
{
    private ?int $saidaMin = null;

    public function __construct(
        public string $placa,
        private int $entradaMin,
        private float $tarifaHora
    ) {
        if (trim($placa) == '')
            throw new InvalidArgumentException('Placa não pode ser vazia!');
        if ($tarifaHora <= 0)
            throw new InvalidArgumentException('Número de tarifa inválido!');
        if ($entradaMin < 0)
            throw new InvalidArgumentException('Entrada não pode ser negativa!');
    }

    public function registrarSaida(int $minuto): bool
    {
        if ($minuto <= $this->entradaMin)
            return false;
        elseif ($this->saidaMin != null)
            return false;

        $this->saidaMin = $minuto;
        return true;
    }

    public function duracaoMin(): int
    {
        if ($this->saidaMin == null)
            return 0;

        return $this->saidaMin - $this->entradaMin;
    }

    public function valorAPagar(): float
    {
        $horas = ceil($this->duracaoMin() / 60);

        return $horas * $this->tarifaHora;
    }

    public function resumo(): string
    {
        return "Placa: {$this->placa}\nDuração: {$this->duracaoMin()}\nValor: {$this->valorAPagar()}";
    }
}