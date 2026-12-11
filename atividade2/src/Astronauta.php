<?php

namespace App;

use InvalidArgumentException;

class Astronauta
{
    private int $cilindros = 5;

    public function __construct(
        private int $vida,
        private int $energia,
        private int $oxigenio
    ) {
        if ($vida > 100 || $energia > 100 || $oxigenio > 100)
            throw new InvalidArgumentException('Atributos não podem ser maiores do que 100!');

        if ($vida < 0 || $energia < 0 || $oxigenio < 0)
            throw new InvalidArgumentException('Atributos não podem ser menores do que 0!');
    }

    private function validar(int $var): int
    {
        if ($var > 100)
            return 100;
        if ($var < 0)
            return 0;

        return $var;
    }

    public function explorar(): bool
    {
        if ($this->energia == 0 || $this->oxigenio == 0 || $this->vida == 0)
            return false;
        
        $this->energia -= 20;
        $this->energia = $this->validar($this->energia);

        if ($this->oxigenio <= 20) {
            $this->vida -= 20;
            $this->vida = $this->validar($this->vida);
        }
        $this->oxigenio -= 20;
        $this->oxigenio = $this->validar($this->oxigenio);
        return true;
    }

    public function descansar(): bool
    {
        if ($this->vida == 0)
            return false;
    
        $this->energia += 70;
        $this->energia = $this->validar($this->energia);
        return true;
    }

    public function utilizarCilindro(): bool
    {
        if ($this->cilindros == 0 || $this->oxigenio == 100 || $this->vida == 0)
            return false;

        $this->cilindros--;
        $this->oxigenio = 100;
        return true;
    }

    public function alimentar(): bool
    {
        $this->vida += 50;
        $this->vida = $this->validar($this->vida);
        return true;
    }

    public function resumo(): string
    {
        return "Vida: {$this->vida}\nEnergia: {$this->energia}\nOxigênio: {$this->oxigenio}\nCilindros de Oxigênio: {$this->cilindros}";
    }
}