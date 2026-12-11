<?php

namespace App;

use InvalidArgumentException;

class BateriaDispositivo
{
    
    public function __construct(
        public string $dispositivo,
        private int $carga
    ) {
        if (trim($dispositivo) == '')
            throw new InvalidArgumentException('Dispositivo não pode ser vazio!');   
        if ($carga < 0 || $carga > 100)
            throw new InvalidArgumentException('Carga inválida!');
    }

    public function usar(int $minutos): bool
    {
        if ($this->carga == 0)
            return false;
        if ($minutos <=0)
            return false;
    
        $custo = (int) ceil($minutos / 5);

        if ($this->carga - $custo < 0){
            $this->carga = 0;
            return false;
        }

        $this->carga -= $custo;
        return true;
    }

    public function carregar(int $percentual): int
    {
        if ($percentual <= 0)
            return 0;
    
        if ($percentual + $this->carga > 100){
            $carregado = 100 - $this->carga;
            $this->carga = 100;
            return $carregado;
        }

        $this->carga += $percentual;
        return $percentual;
    }

    public function nivel(): int
    {
        return $this->carga;
    }

    public function estaCritica(): bool
    {
        if ($this->carga <= 15)
            return true;
        return false;
    }

    public function status(): string
    {
        return "Dispositivo: {$this->dispositivo}\nNível: {$this->carga}%";
    }
}