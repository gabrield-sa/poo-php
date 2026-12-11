<?php

namespace App;

use InvalidArgumentException;

class CronometroTreino
{
    private int $segundosAcumulados = 0;

    public function __construct(
        public string $atividade
    ) {
        if (trim($atividade) == '' )
            throw new InvalidArgumentException('Atividade não pode ser vazia!');
    }

    public function adicionarTempo(int $segundos): bool
    {
        if ($segundos <= 0)
            return false;
        
        $this->segundosAcumulados += $segundos;
        return true;
    }

    public function zerar(): void
    {
        $this->segundosAcumulados = 0;
    }

    public function totalMinutos(): float
    {
        return $this->segundosAcumulados / 60;
    }

    public function formatarTempo(): string
    {
        $segundos = $this->segundosAcumulados % 60;
        $minutos = intdiv($this->segundosAcumulados % 3600, 60);
        $horas = intdiv($this->segundosAcumulados, 3600);

        // HH:MM:SS
        return sprintf('%02d:%02d:%02d', $horas, $minutos, $segundos);
    }
}