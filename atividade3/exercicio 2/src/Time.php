<?php

namespace App;

use InvalidArgumentException;

class Time
{
    private array $jogadores = [];
    private array $numeros = [];

    public function __construct(
        private string $nomeTime
    ) {
        if (trim($nomeTime) == '') {
            throw new InvalidArgumentException('Nome do time não pode ser vazio!');
        }
    }

    public function cadastrarJogador(Jogador $jogador): void
    {
        $numero = $jogador->getNumero();

        foreach ($this->jogadores as $jogadorCadastrado) {
            if ($jogadorCadastrado->getNumero == $numero) {
                throw new InvalidArgumentException("Número do jogador em uso!");
            }
        }

        $this->jogadores[] = $jogador;
    }

    public function consultarEscalacao(): void
    {
        foreach ($this->jogadores as $jogador) {
            echo "Numero - {$jogador->getNumero()} | Nome - {$jogador->getNome()} | Posição - {$jogador->getPosicao()}\n";
        }
    }

    public function consultarNum(string $num): string
    {
        foreach ($this->jogadores as $jogador) {
            if ($jogador->getNumero == $num) {
                return "Numero - {$jogador->getNumero()} | Nome - {$jogador->getNome()} | Posição - {$jogador->getPosicao()}";
            }
        }

        return "Jogador com número {$num} não encontrado!";
    }
}