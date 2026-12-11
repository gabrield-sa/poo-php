<?php

namespace App;

class RegistroMissoes
{
    private array $missoes = [];

    public function disponibilizarMissao(Missao $missao): void
    {
        $this->missoes[] = $missao;
    }

    public function consultarMissoes(): void
    {
        if (count($this->missoes) == 0) {
            echo "Nenhuma missão cadastrada!\n";
            return;
        }

        foreach ($this->missoes as $missao) {
            echo "{$missao->resumo()}\n";
        }
    }

    public function consultarPendentes(): void
    {
        $pendentes = 0;

        foreach ($this->missoes as $missao) {
            if ($missao->estaConcluida() == false) {
                echo "{$missao->resumo()}\n";
                $pendentes++;
            }
        }

        if ($pendentes == 0)
            echo "Nenhuma missão pendente!\n";
    }

    public function concluirMissao(string $titulo): bool
    {
        foreach ($this->missoes as $missao) {
            if ($missao->getTitulo() == $titulo) {
                return $missao->concluir();
            }
        }

        return false;
    }

    public function totalMoedasConcluidas(): int
    {
        $total = 0;

        foreach ($this->missoes as $missao) {
            if ($missao->estaConcluida()) {
                $total += $missao->getRecompensa();
            }
        }

        return $total;
    }
}
