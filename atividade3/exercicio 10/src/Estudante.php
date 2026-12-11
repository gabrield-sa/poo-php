<?php

namespace App;

use InvalidArgumentException;

class Estudante
{
    public function __construct(
        private string $nome,
        private string $ra,
        private Acompanhamento $acompanhamento
    ) {
        if (trim($nome) == '' || trim($ra) == '') {
            throw new InvalidArgumentException('Nome e RA não podem ser vazios!');
        }
    }

    public function adicionarAtividade(Atividade $atividade): bool
    {
        return $this->acompanhamento->adicionarAtividade($atividade);
    }

    public function registrarNota(string $titulo, float $nota): bool
    {
        return $this->acompanhamento->registrarNota($titulo, $nota);
    }

    public function consultarAtividades(): void
    {
        $this->acompanhamento->consultarAtividades();
    }

    public function consultarNaoAvaliadas(): void
    {
        $this->acompanhamento->consultarNaoAvaliadas();
    }

    public function desempenho(): float
    {
        return $this->acompanhamento->desempenho();
    }

    public function resumo(): string
    {
        return "Estudante: {$this->nome}\nRA: {$this->ra}\n{$this->acompanhamento->resumo()}";
    }
}
