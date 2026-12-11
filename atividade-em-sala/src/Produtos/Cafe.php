<?php

namespace App\Produtos;

class Cafe extends Bebida
{
    protected function etapaEspecifica(): string
    {
        return "Passando o café no filtro.";
    }
}