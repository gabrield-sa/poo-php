<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Livro;
use App\Biblioteca;

$biblioteca1 = new Biblioteca("Biblioteca Central");
echo "Biblioteca 1 (recém-criada)\n";
$biblioteca1->consultarCatalogo();

$livro1 = new Livro("Clean Code", "Robert C. Martin", "978-0132350884");
$livro2 = new Livro("Domain-Driven Design", "Eric Evans", "978-0321125217");
$livro3 = new Livro("O Programador Pragmático", "Andrew Hunt", "978-0135957059");

$biblioteca1->cadastrarLivro($livro1);
$biblioteca1->cadastrarLivro($livro2);
$biblioteca1->cadastrarLivro($livro3);

echo "\nCadastrando 3 livros...\n";
$biblioteca1->consultarCatalogo();

echo "\nTestando livro com ISBN repetido...\n";
$livro4 = new Livro("Clean Code (2ª cópia)", "Robert C. Martin", "978-0132350884");
if ($biblioteca1->cadastrarLivro($livro4))
    echo "Livro cadastrado!";
else
    echo "ISBN já cadastrado!";

echo "\n\nEmprestando o livro 978-0132350884...\n";
if ($biblioteca1->emprestarLivro("978-0132350884"))
    echo "Empréstimo realizado!";
else
    echo "Não foi possível emprestar!";
echo "\n";
$biblioteca1->consultarCatalogo();

echo "\nTestando emprestar livro já emprestado...\n";
if ($biblioteca1->emprestarLivro("978-0132350884"))
    echo "Empréstimo realizado!";
else
    echo "Livro indisponível!";

echo "\n\nTestando emprestar livro inexistente...\n";
if ($biblioteca1->emprestarLivro("000"))
    echo "Empréstimo realizado!";
else
    echo "Livro não encontrado!";

echo "\n\nDevolvendo o livro 978-0132350884...\n";
if ($biblioteca1->devolverLivro("978-0132350884"))
    echo "Devolução realizada!";
else
    echo "Não foi possível devolver!";
echo "\n";
$biblioteca1->consultarCatalogo();

echo "\nTestando devolver livro que não está emprestado...\n";
if ($biblioteca1->devolverLivro("978-0132350884"))
    echo "Devolução realizada!";
else
    echo "Livro não está emprestado!";

echo "\n\nTestando livro com título vazio...";
try {
    $livro5 = new Livro("", "Autor", "111");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando biblioteca sem nome...";
try {
    $biblioteca2 = new Biblioteca("   ");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
