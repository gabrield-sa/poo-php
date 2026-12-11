<?php

namespace App;

use InvalidArgumentException;

class DroneEntrega
{
    private int $bateria = 100;
    private float $cargaAtualKg = 0;
    private string $status = 'disponivel';

    public function __construct(
        private string $identificador,
        private float $cargaMaximaKg
    ) {
        if (trim($identificador) === '')
            throw new InvalidArgumentException('Identificador não pode ser vazio!');

        if ($cargaMaximaKg <= 0)
            throw new InvalidArgumentException('Carga máxima precisa ser positiva!');
    }

    private function consumoEstimado(float $distanciaKm): int
    {
        return round($distanciaKm * 2);
    }

    public function carregarPacote(float $peso): void
    {
        if ($this->status != 'disponivel')
            throw new InvalidArgumentException('Drone não está disponível para carregar!');

        if ($peso <= 0)
            throw new InvalidArgumentException('Peso precisa ser positivo!');

        if ($peso > $this->cargaMaximaKg)
            throw new InvalidArgumentException('Peso ultrapassa a capacidade máxima do drone!');

        $this->cargaAtualKg = $peso;
    }

    public function decolar(float $distanciaKm): void
    {
        if ($this->cargaAtualKg <= 0)
            throw new InvalidArgumentException('Não há pacote carregado para decolar!');

        if ($this->status != 'disponivel')
            throw new InvalidArgumentException('Drone não está disponível para decolar!');

        $consumo = $this->consumoEstimado($distanciaKm);

        if ($consumo > $this->bateria)
            throw new InvalidArgumentException('Bateria insuficiente para essa distância!');

        $this->bateria -= $consumo;
        $this->status = 'em_voo';
    }

    public function finalizarEntrega(): void
    {
        if ($this->status != 'em_voo')
            throw new InvalidArgumentException('Drone não está em voo!');

        $this->cargaAtualKg = 0;
        $this->status = 'disponivel';
    }

    public function recarregar(): void
    {
        if ($this->status == 'em_voo')
            throw new InvalidArgumentException('Não é possível recarregar em voo!');

        $this->bateria = 100;
    }

    public function status(): string
    {
        return "Identificador: {$this->identificador}\nBateria: {$this->bateria}%\nCarga Atual: {$this->cargaAtualKg}kg\nCarga Máxima: {$this->cargaMaximaKg}kg\nStatus: {$this->status}";
    }
}