<?php

namespace App\Personagens;

class Mago extends Personagem
{
    private string $elemento;
    public function __construct(string $nome, string $elemento) 
    {
        parent::__construct($nome);
        $this->elemento = $elemento;
    }

    #[\Override] #opcional, funciona sem
    public function apresentar(): string
    {
        return parent::apresentar() . ' Sou um mago e uso o elemento ' . $this->elemento . '.'; 
    }

    #[\Override]
    protected function custoAtaque(): int
    {
        return 30;
    }

    #[\Override]
    protected function executarAtaque(): string
    {
        return $this->getNome() . ' usou um feitiço com o elemento ' . $this->elemento . '!';
    }
}