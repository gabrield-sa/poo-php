<?php

namespace App;

use InvalidArgumentException;

class DroneInspecao
{
    private int $bateria = 100;
    private float $distanciaTotal = 0;
    private bool $emVoo = false;

    public function __construct(
        public string $modelo
    ) {
        if (trim($modelo) == '')
            throw new InvalidArgumentException('Modelo não pode ser vazio!');
    }

    public function decolar(): bool
    {
        if ($this->bateria < 20 || $this->emVoo == true)
            return false;

        $this->emVoo = true;
        return true;
    }

    public function voar(float $km): bool
    {
        if ($km <= 0)
            return false;
        
        if ($this->emVoo == false)
            return false;

        if ($this->bateria == 0)
            return false;

        $kmPossivel = $this->bateria / 5;

        if ($km <= $kmPossivel) {
            $this->distanciaTotal += $km;
            $this->bateria -= (int) ceil($km * 5);
        } else {
            $this->distanciaTotal += $kmPossivel;
            $this->bateria = 0;
        }
        
        return true;
    }

    public function pousar(): bool
    {
        if ($this->emVoo == false)
            return false;

        $this->emVoo = false;
        return true;
    }

    public function recarregar(int $percentual): int
    {
        if ($percentual <= 0)
            return $this->bateria;

        if ($this->bateria + $percentual > 100){
            $this->bateria = 100;
            return $this->bateria;
        }

        $this->bateria += $percentual;
        return $this->bateria;
    }

    public function status(): string
    {
        if ($this->emVoo)
            return "Bateria: {$this->bateria}%\nDistância: {$this->distanciaTotal} km\nSituação do voo: Em voo";

        return "Bateria: {$this->bateria}%\nDistância: {$this->distanciaTotal} km\nSituação do voo: Pousado";
    }
}