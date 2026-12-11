<?php

namespace App\Produtos;

class Cha extends Bebida
{
    protected function etapaEspecifica(): string
    {
        return "Adicionando o chá.";
    }
}