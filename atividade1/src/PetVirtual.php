<?php

namespace App;

use InvalidArgumentException;

class PetVirtual
{
    private int $fome = 50;
    private int $energia = 50;
    private int $felicidade = 50;

    public function __construct(
        private string $nome
    ) {
        if (trim($nome) == '') {
            throw new InvalidArgumentException('Nome não pode ser vazio!');
        }
    }

    private function limitar(int $valor): int
    {
        if ($valor > 100)
            return 100;
        elseif ($valor < 0)
            return 0;
        else
            return $valor;
    }
    
    public function alimentar(): void
    {
        $this->fome += 20;
        $this->fome = $this->limitar($this->fome);

        $this->felicidade += 15;
        $this->felicidade = $this->limitar($this->felicidade);

        $this->energia += 10;
        $this->energia = $this->limitar($this->energia);
    }
    
    public function brincar(): void
    {
        $this->felicidade += 30;
        $this->felicidade = $this->limitar($this->felicidade);

        $this->energia -= 25;
        $this->energia = $this->limitar($this->energia);
    }

    public function dormir(): void
    {
        $this->fome -= 20;
        $this->fome = $this->limitar($this->fome);

        $this->energia += 40;
        $this->energia = $this->limitar($this->energia);
    }

    public function status(): string
    {
        return "Nome: {$this->nome}\nFome: {$this->fome}\nEnergia: {$this->energia}\nFelicidade: {$this->felicidade}";
    }
}