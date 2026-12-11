<?php

namespace App;

class Carrinho
{
    private array $produtos = [];

    public function adicionarProduto(Produto $produto): bool
    {
        foreach ($this->produtos as $produtoNoCarrinho) {
            if ($produto->getCodigo() == $produtoNoCarrinho->getCodigo()) {
                return false;
            }
        }

        $this->produtos[] = $produto;
        return true;
    }

    public function removerProduto(string $codigo): bool
    {
        foreach ($this->produtos as $indice => $produtoNoCarrinho) {
            if ($produtoNoCarrinho->getCodigo() == $codigo) {
                unset($this->produtos[$indice]);
                $this->produtos = array_values($this->produtos);
                return true;
            }
        }

        return false;
    }

    public function consultarItens(): void
    {
        if (count($this->produtos) == 0) {
            echo "Carrinho vazio!\n";
            return;
        }

        foreach ($this->produtos as $produto) {
            echo "Código - {$produto->getCodigo()} | Produto - {$produto->getNome()} | Preço - R\${$produto->getPreco()}\n";
        }
    }

    public function quantidadeItens(): int
    {
        return count($this->produtos);
    }

    public function valorTotal(): float
    {
        $total = 0;

        foreach ($this->produtos as $produto) {
            $total += $produto->getPreco();
        }

        return $total;
    }
}
