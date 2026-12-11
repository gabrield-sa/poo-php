<?php

namespace App;

use InvalidArgumentException;

class Sessao
{
    private array $ingressos = [];

    public function __construct(
        private string $filme,
        private int $totalPoltronas
    ) {
        if (trim($filme) == '') {
            throw new InvalidArgumentException('O nome do filme não pode ser vazio!');
        }

        if ($totalPoltronas <= 0) {
            throw new InvalidArgumentException('A quantidade de poltronas deve ser positiva!');
        }
    }

    public function venderIngresso(Ingresso $ingresso): bool
    {
        if ($ingresso->getPoltrona() > $this->totalPoltronas)
            return false;

        foreach ($this->ingressos as $ingressoVendido) {
            if ($ingressoVendido->getPoltrona() == $ingresso->getPoltrona()) {
                return false;
            }
        }

        $this->ingressos[] = $ingresso;
        return true;
    }

    public function consultarPoltronasOcupadas(): void
    {
        if (count($this->ingressos) == 0) {
            echo "Nenhuma poltrona ocupada!\n";
            return;
        }

        foreach ($this->ingressos as $ingresso) {
            echo "{$ingresso->resumo()}\n";
        }
    }

    public function poltronasDisponiveis(): int
    {
        return $this->totalPoltronas - count($this->ingressos);
    }

    public function arrecadacaoTotal(): float
    {
        $total = 0;

        foreach ($this->ingressos as $ingresso) {
            $total += $ingresso->getValor();
        }

        return $total;
    }

    public function resumo(): string
    {
        return "Filme: {$this->filme}\nPoltronas disponíveis: {$this->poltronasDisponiveis()}/{$this->totalPoltronas}\nArrecadação: R\${$this->arrecadacaoTotal()}";
    }
}
