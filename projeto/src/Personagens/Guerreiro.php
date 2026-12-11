<?php

namespace App\Personagens;

class Guerreiro extends Personagem
{
    private string $arma;

    public function __construct(string $nome, string $arma) 
    {
        parent::__construct($nome);
        $this->arma = $arma;
    }

    #[\Override] #opcional, funciona sem
    public function apresentar(): string
    {
        return parent::apresentar() . ' Sou um guerreiro e uso ' . $this->arma . '.'; 
    }

    #[\Override]
    protected function custoAtaque(): int
    {
        return 20;
    }

    #[\Override]
    protected function executarAtaque(): string
    {
        return $this->getNome() . ' atacou com ' . $this->arma . '!';
    }
}