<?php

namespace App;

use InvalidArgumentException;

class Acompanhamento
{
    private array $atividades = [];

    public function __construct(
        private string $disciplina,
        private int $cargaHoraria
    ) {
        if (trim($disciplina) == '') {
            throw new InvalidArgumentException('O nome da disciplina não pode ser vazio!');
        }

        if ($cargaHoraria <= 0) {
            throw new InvalidArgumentException('A carga horária deve ser positiva!');
        }
    }

    public function adicionarAtividade(Atividade $atividade): bool
    {
        foreach ($this->atividades as $atividadeCadastrada) {
            if ($atividadeCadastrada->getTitulo() == $atividade->getTitulo()) {
                return false;
            }
        }

        $this->atividades[] = $atividade;
        return true;
    }

    public function registrarNota(string $titulo, float $nota): bool
    {
        foreach ($this->atividades as $atividade) {
            if ($atividade->getTitulo() == $titulo) {
                return $atividade->registrarNota($nota);
            }
        }

        return false;
    }

    public function consultarAtividades(): void
    {
        if (count($this->atividades) == 0) {
            echo "Nenhuma atividade cadastrada!\n";
            return;
        }

        foreach ($this->atividades as $atividade) {
            echo "{$atividade->resumo()}\n";
        }
    }

    public function consultarNaoAvaliadas(): void
    {
        $naoAvaliadas = 0;

        foreach ($this->atividades as $atividade) {
            if ($atividade->foiAvaliada() == false) {
                echo "{$atividade->resumo()}\n";
                $naoAvaliadas++;
            }
        }

        if ($naoAvaliadas == 0)
            echo "Nenhuma atividade pendente de avaliação!\n";
    }

    public function desempenho(): float
    {
        $somaObtida = 0;
        $somaMaxima = 0;

        foreach ($this->atividades as $atividade) {
            $somaMaxima += $atividade->getValorMaximo();

            if ($atividade->foiAvaliada()) {
                $somaObtida += $atividade->getNota();
            }
        }

        if ($somaMaxima == 0)
            return 0;

        return round($somaObtida / $somaMaxima * 100, 2);
    }

    public function resumo(): string
    {
        return "Disciplina: {$this->disciplina}\nCarga horária: {$this->cargaHoraria}h\nDesempenho: {$this->desempenho()}%";
    }
}
