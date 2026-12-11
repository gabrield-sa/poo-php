<?php

namespace App;

use InvalidArgumentException;

class Semaforo
{
    private string $cor = "vermelho";
    private int $ciclosCompletos = 0;

    public function __construct(
        public string $local
    ) {
        if (trim($local) == '')
            throw new InvalidArgumentException('Local não pode ser vazio!');
    }

    public function avancar(): void
    {
        if ($this->cor == "vermelho")
            $this->cor = "verde";
        elseif ($this->cor == "verde")
            $this->cor = "amarelo";
        elseif ($this->cor == "amarelo"){
            $this->cor = "vermelho";
            $this->ciclosCompletos += 1;
        }
        else
            throw new InvalidArgumentException('Cor inválida!');
    }

    public function podePassar(): bool
    {
        if ($this->cor == "verde")
            return true;
        return false;
    }

    public function estado(): string
    {
        return "Local: {$this->local}\nCor atual: {$this->cor}\nCiclos completos: {$this->ciclosCompletos}";
    }
}