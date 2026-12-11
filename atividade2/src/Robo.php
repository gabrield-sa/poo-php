<?php

namespace App;

use InvalidArgumentException;

class Robo
{
    public function __construct(
        private string $nome,
        private int $energia, //maximo 100 - minimo 0
        private int $integridadeEstrutural, //maximo 100 - minimo 0
        private int $pontuacao //maximo 100 - minimo 0
    ) {
        if (trim($nome) == '')
            throw new InvalidArgumentException('Nome não pode ser vazio!');
        
        if ($energia > 100 || $integridadeEstrutural > 100 || $pontuacao > 100)
            throw new InvalidArgumentException('Atributos não podem ser maiores do que 100!');
        
        if ($energia < 0 || $integridadeEstrutural < 0 || $pontuacao < 0)
            throw new InvalidArgumentException('Atributos não podem ser menores do que 0!');
    }
            
    private function validar(int $var): int
    {
        if ($var > 100)
            return 100;
        if ($var < 0)
            return 0;

        return $var;
    }

    public function treinar(): bool
    {
        if ($this->energia < 20 || $this->integridadeEstrutural == 0)
            return false;
    
        $this->pontuacao += 15;
        $this->pontuacao = $this->validar($this->pontuacao);

        $this->energia -= 20;

        return true;
    }
    
    public function combate(): bool
    {
        if ($this->energia < 35 || $this->integridadeEstrutural == 0)
            return false;
    
        $this->energia -= 35;

        $this->integridadeEstrutural -= 30;
        $this->integridadeEstrutural = $this->validar($this->integridadeEstrutural);

        return true;
    }

    public function recarregar(): bool
    {
        $this->energia = 100;
        return true;
    }

    public function consertar(): bool
    {
        $this->integridadeEstrutural = 100;
        return true;
    }

    public function status(): string
    {
        return "Nome: {$this->nome}\nEnergia: {$this->energia}\nIntegridade Estrutural: {$this->integridadeEstrutural}\nPontuação: {$this->pontuacao}";
    }
}