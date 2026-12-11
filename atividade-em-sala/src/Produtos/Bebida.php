<?php

namespace App\Produtos;
use App\Contratos\Preparavel;
use Override;

abstract class Bebida implements Preparavel
{
    public function __construct(
        private string $nome,
        private float $preco,
        private float $volume
    ) {}

    public function getNome(): string
    {
        return $this->nome;
    }

    #[Override]
    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getVolume(): float
    {
        return $this->volume;
    }

    #[Override]
    public function getDescricao(): string
    {
        return "{$this->nome} ({$this->volume}ml)";
    }

    #[Override]
    final public function preparar(): string
    {
        return $this->aquecerAgua() . ' ' . $this->etapaEspecifica();
    }

    protected function aquecerAgua(): string
    {
        return "Aquecendo água para {$this->nome}...";
    }

    abstract protected function etapaEspecifica(): string;
}