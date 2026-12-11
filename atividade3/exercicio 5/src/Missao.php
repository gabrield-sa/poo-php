<?php

namespace App;

use InvalidArgumentException;

class Missao
{
    private bool $concluida = false;

    public function __construct(
        private string $titulo,
        private string $descricao,
        private int $recompensa
    ) {
        if (trim($titulo) == '' || trim($descricao) == '') {
            throw new InvalidArgumentException('Título e descrição não podem ser vazios!');
        }

        if ($recompensa < 0) {
            throw new InvalidArgumentException('A recompensa não pode ser negativa!');
        }
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getRecompensa(): int
    {
        return $this->recompensa;
    }

    public function estaConcluida(): bool
    {
        return $this->concluida;
    }

    public function concluir(): bool
    {
        if ($this->concluida == true)
            return false;

        $this->concluida = true;
        return true;
    }

    public function resumo(): string
    {
        $situacao = $this->concluida ? "Concluída" : "Pendente";

        return "Missão - {$this->titulo} | Descrição - {$this->descricao} | Recompensa - {$this->recompensa} moedas | Situação - {$situacao}";
    }
}
