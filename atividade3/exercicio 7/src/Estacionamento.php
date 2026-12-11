<?php

namespace App;

use InvalidArgumentException;

class Estacionamento
{
    private array $veiculos = [];

    public function __construct(
        private int $capacidade
    ) {
        if ($capacidade <= 0) {
            throw new InvalidArgumentException('A capacidade deve ser positiva!');
        }
    }

    public function registrarEntrada(Veiculo $veiculo): bool
    {
        if (count($this->veiculos) >= $this->capacidade)
            return false;

        foreach ($this->veiculos as $veiculoEstacionado) {
            if ($veiculoEstacionado->getPlaca() == $veiculo->getPlaca()) {
                return false;
            }
        }

        $this->veiculos[] = $veiculo;
        return true;
    }

    public function registrarSaida(string $placa): bool
    {
        foreach ($this->veiculos as $indice => $veiculoEstacionado) {
            if ($veiculoEstacionado->getPlaca() == $placa) {
                unset($this->veiculos[$indice]);
                $this->veiculos = array_values($this->veiculos);
                return true;
            }
        }

        return false;
    }

    public function localizarVeiculo(string $placa): string
    {
        foreach ($this->veiculos as $veiculoEstacionado) {
            if ($veiculoEstacionado->getPlaca() == $placa) {
                return $veiculoEstacionado->resumo();
            }
        }

        return "Veículo com placa {$placa} não encontrado!";
    }

    public function vagasLivres(): int
    {
        return $this->capacidade - count($this->veiculos);
    }

    public function consultarVeiculos(): void
    {
        if (count($this->veiculos) == 0) {
            echo "Estacionamento vazio!\n";
            return;
        }

        foreach ($this->veiculos as $veiculo) {
            echo "{$veiculo->resumo()}\n";
        }
    }
}
