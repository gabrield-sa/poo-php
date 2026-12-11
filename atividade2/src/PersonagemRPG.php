<?php

namespace App;

use InvalidArgumentException;

class PersonagemRPG
{
    private int $vida = 100;
    private int $energia = 100;

    public function __construct(
        public string $nome,
        public string $classe
    ) {
        if (trim($nome) == '')
            throw new InvalidArgumentException('Nome não pode ser vazio!');
        if (trim($classe) == '')
            throw new InvalidArgumentException('Classe não pode ser vazia!');
    }

    public function receberDano(int $pontos): bool
    {
        if ($pontos <= 0)
            return false;

        if (($this->vida - $pontos) < 0){
            $this->vida = 0;
            return true;
        }

        $this->vida -= $pontos;
        return true;
    }

    public function curar(int $pontos): bool
    {
        if ($pontos <= 0)
            return false;

        if (($this->vida + $pontos) > 100){
            $this->vida = 100;
            return true;
        }

        $this->vida += $pontos;
        return true;
    }

    public function usarHabilidade(int $custoEnergia): bool
    {
        if ($custoEnergia <= 0)
            return false;

        if ($custoEnergia > $this->energia)
            return false;

        if ($this->vida <= 0)
            return false;

        $this->energia -= $custoEnergia;
        return true;
    }

    public function descansar(int $pontos): bool
    {
        if ($pontos <= 0)
            return false;
        
        if (($pontos + $this->energia) > 100){
            $this->energia = 100;
            return true;   
        }

        $this->energia += $pontos;
        return true;
    }

    public function status(): string
    {
        return "Nome: {$this->nome}\nClasse: {$this->classe}\nVida: {$this->vida}\nEnergia: {$this->energia}";
    }
}