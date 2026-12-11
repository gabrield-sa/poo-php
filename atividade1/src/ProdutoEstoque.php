<?php

namespace App;

use InvalidArgumentException;

class ProdutoEstoque
{
    private float $precoFinal;
    private float $desconto = 0;

    public function __construct(
        private string $nome,
        private float $preco,
        private int $estoque
    ) {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('Nome não pode ser vazio!');
        }

        if ($preco <= 0) {
            throw new InvalidArgumentException('Preço precisa ser maior que 0!');
        }

        if ($estoque < 0) {
            throw new InvalidArgumentException('Estoque precisa ser maior ou igual a zero!');
        }

        $this->precoFinal = $preco;
    }

    public function aplicarDesconto(float $percentual): void
    {
        if ($percentual <= 0 || $percentual > 50) {
            throw new InvalidArgumentException("Apenas descontos maiores do que 0 e no máximo 50%!");
        }

        $this->desconto = $percentual;
        $this->precoFinal = round($this->preco - ($this->preco * $percentual / 100), 2);
    }

    public function repor(int $quantidade): void
    {
        if ($quantidade <= 0) {
            throw new InvalidArgumentException('Apenas quantidades positivas!');
        }

        $this->estoque += $quantidade;
    }

    public function reservar(int $quantidade): void
    {
        if ($quantidade <= 0) {
            throw new InvalidArgumentException('Quantidade inválida!');
        }

        if ($quantidade > $this->estoque) {
            throw new InvalidArgumentException('Quantidade maior do que o estoque!');
        }

        $this->estoque -= $quantidade;
    }


    public function consultarPreco(): string
    {
        return "Preço: {$this->preco}";
    }

    public function consultarEstoque(): string
    {
        return "Estoque: {$this->estoque}";
    }
    public function descricao(): string
    {
      return "Nome: {$this->nome}\nPreço Original: {$this->preco}\nDesconto: {$this->desconto}%\nPreço Final: {$this->precoFinal}\nEstoque: {$this->estoque}";
    }
}