<?php

namespace App;

use InvalidArgumentException;

class Biblioteca
{
    private array $livros = [];

    public function __construct(
        private string $nome
    ) {
        if (trim($nome) == '') {
            throw new InvalidArgumentException('Nome da biblioteca não pode ser vazio!');
        }
    }

    public function cadastrarLivro(Livro $livro): bool
    {
        foreach ($this->livros as $livroCadastrado) {
            if ($livroCadastrado->getIsbn() == $livro->getIsbn()) {
                return false;
            }
        }

        $this->livros[] = $livro;
        return true;
    }

    public function consultarCatalogo(): void
    {
        if (count($this->livros) == 0) {
            echo "Catálogo vazio!\n";
            return;
        }

        foreach ($this->livros as $livro) {
            echo "{$livro->resumo()}\n";
        }
    }

    public function emprestarLivro(string $isbn): bool
    {
        foreach ($this->livros as $livro) {
            if ($livro->getIsbn() == $isbn) {
                return $livro->emprestar();
            }
        }

        return false;
    }

    public function devolverLivro(string $isbn): bool
    {
        foreach ($this->livros as $livro) {
            if ($livro->getIsbn() == $isbn) {
                return $livro->devolver();
            }
        }

        return false;
    }
}
