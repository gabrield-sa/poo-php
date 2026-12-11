<?php

namespace App;

use InvalidArgumentException;

class Turma
{
    private array $estudantes = [];

    public function __construct(
        private string $identificacao,
        private int $capacidade
    ) {
        if (trim($identificacao) == '') {
            throw new InvalidArgumentException('A identificação da turma não pode ser vazia!');
        }

        if ($capacidade <= 0) {
            throw new InvalidArgumentException('A capacidade deve ser positiva!');
        }
    }

    public function matricular(Estudante $estudante): bool
    {
        if (count($this->estudantes) >= $this->capacidade)
            return false;

        foreach ($this->estudantes as $estudanteMatriculado) {
            if ($estudanteMatriculado->getRa() == $estudante->getRa()) {
                return false;
            }
        }

        $this->estudantes[] = $estudante;
        return true;
    }

    public function consultarEstudantes(): void
    {
        if (count($this->estudantes) == 0) {
            echo "Nenhum estudante matriculado!\n";
            return;
        }

        foreach ($this->estudantes as $estudante) {
            echo "{$estudante->resumo()}\n";
        }
    }

    public function quantidadeMatriculados(): int
    {
        return count($this->estudantes);
    }

    public function mediaGeral(): float
    {
        if (count($this->estudantes) == 0)
            return 0;

        $soma = 0;

        foreach ($this->estudantes as $estudante) {
            $soma += $estudante->getNotaFinal();
        }

        return round($soma / count($this->estudantes), 2);
    }

    public function quantidadeAprovados(): int
    {
        $aprovados = 0;

        foreach ($this->estudantes as $estudante) {
            if ($estudante->getNotaFinal() >= 6) {
                $aprovados++;
            }
        }

        return $aprovados;
    }

    public function resumo(): string
    {
        return "Turma: {$this->identificacao}\nMatriculados: {$this->quantidadeMatriculados()}/{$this->capacidade}\nMédia geral: {$this->mediaGeral()}\nAprovados: {$this->quantidadeAprovados()}";
    }
}
