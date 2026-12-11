<?php

namespace App;

use InvalidArgumentException;

class Livro
{
    private bool $disponivel = true;

    public function __construct(
        private string $titulo,
        private string $autor,
        private string $isbn
    ) {
        if (trim($titulo) == '' || trim($autor) == '' || trim($isbn) == '') {
            throw new InvalidArgumentException('Título, autor e ISBN não podem ser vazios!');
        }
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function estaDisponivel(): bool
    {
        return $this->disponivel;
    }

    public function emprestar(): bool
    {
        if ($this->disponivel == false)
            return false;

        $this->disponivel = false;
        return true;
    }

    public function devolver(): bool
    {
        if ($this->disponivel == true)
            return false;

        $this->disponivel = true;
        return true;
    }

    public function resumo(): string
    {
        $situacao = $this->disponivel ? "Disponível" : "Emprestado";

        return "ISBN - {$this->isbn} | Título - {$this->titulo} | Autor - {$this->autor} | Situação - {$situacao}";
    }
}
