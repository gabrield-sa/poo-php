<?php

namespace App\Contratos;

interface Preparavel
{
    public function getDescricao(): string;

    public function getPreco(): float;

    public function preparar(): string;
}