<?php

namespace App;

use InvalidArgumentException;

class PersonagemRPG
{
    private int $vidaAtual;
    private int $energia = 100;

    public function __construct(
        private string $nome,
        private int $vidaMaxima
 ) {
    if (trim($nome) == "") {
        throw new InvalidArgumentException('Nome não pode ser vazio!');
    }

    if ($vidaMaxima <= 0) {
        throw new InvalidArgumentException('Vida precisa ser positiva!');
    }
    
    $this->vidaAtual = $vidaMaxima;
}

    public function sofrerDano(int $dano): void 
    {
        if ($dano < 0) {
            throw new InvalidArgumentException('Dano não pode ser negativo!');
        }

        $this->vidaAtual -= $dano;

        if ($this->vidaAtual < 0)
            $this->vidaAtual = 0;
    }

    public function curar(int $pontos): void
    {
        if ($pontos < 0) {
            throw new InvalidArgumentException('Não pode ser negativo!');
        }

        if ($pontos + $this->vidaAtual > $this->vidaMaxima) {
            throw new InvalidArgumentException('Cura não pode ultrapassar a vida máxima!');
        }

        $this->vidaAtual += $pontos;
    }

    public function executarAtaque(int $custoEnergia, int $danoBase): int
    {
        if ($this->vidaAtual == 0) {
            throw new InvalidArgumentException('Personagem derrotado!');
        }

        if ($custoEnergia > $this->energia) {
            throw new InvalidArgumentException('Energia insuficiente para o ataque!');
        }

        $this->energia -= $custoEnergia;

        return $danoBase;
    }

    public function descansar(): void
    {
        $this->energia = 100;
    }

    public function estaVivo(): bool
    {
        if ($this->vidaAtual > 0) {
            return true;
        }
        else {
            return false;
        }
    }

    public function status(): string
    {
        return "NOME: {$this->nome}\nVida atual: {$this->vidaAtual}\nVida máxima: {$this->vidaMaxima}\nEnergia: {$this->energia}";
    }
}