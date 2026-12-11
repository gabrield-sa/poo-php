<?php

namespace App;

use InvalidArgumentException;

class Jogador
{
    public function __construct(
        private string $nome,
        private string $numero,
        private string $posicao
    ) {
        if (trim($nome) == '' || trim($numero) == '' || trim($posicao) == '') {
            throw new InvalidArgumentException('Nome, número ou posição inválido!');
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    
    public function getNumero(): string
    {
        return $this->numero;
    }
    public function getPosicao(): string
    {
        return $this->posicao;
    }
}