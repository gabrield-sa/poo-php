<?php

namespace App;

use InvalidArgumentException;

class Veiculo
{
    public function __construct(
        private string $placa,
        private string $modelo,
        private string $proprietario
    ) {
        if (trim($placa) == '' || trim($modelo) == '' || trim($proprietario) == '') {
            throw new InvalidArgumentException('Placa, modelo e proprietário não podem ser vazios!');
        }
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function getProprietario(): string
    {
        return $this->proprietario;
    }

    public function resumo(): string
    {
        return "Placa - {$this->placa} | Modelo - {$this->modelo} | Proprietário - {$this->proprietario}";
    }
}
