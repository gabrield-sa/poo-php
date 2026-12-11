<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Produto;
use App\Carrinho;

$carrinho1 = new Carrinho();
echo "Carrinho 1 (recém-criado)\n";
$carrinho1->consultarItens();
echo "Total: R\${$carrinho1->valorTotal()}";

$produto1 = new Produto("Notebook", 2500, "P001");
$produto2 = new Produto("Mouse", 150.5, "P002");
$produto3 = new Produto("Teclado", 80.25, "P003");

echo "\n\nAdicionando 3 produtos diferentes...\n";
$carrinho1->adicionarProduto($produto1);
$carrinho1->adicionarProduto($produto2);
$carrinho1->adicionarProduto($produto3);
$carrinho1->consultarItens();
echo "Itens: {$carrinho1->quantidadeItens()}\nTotal: R\${$carrinho1->valorTotal()}";

echo "\n\nTestando adicionar o mesmo produto novamente...\n";
if ($carrinho1->adicionarProduto($produto2))
    echo "Produto adicionado!";
else
    echo "Produto já está no carrinho!";
echo "\nItens: {$carrinho1->quantidadeItens()}\nTotal: R\${$carrinho1->valorTotal()}";

echo "\n\nRemovendo o produto P002 (Mouse)...\n";
$carrinho1->removerProduto("P002");
$carrinho1->consultarItens();
echo "Itens: {$carrinho1->quantidadeItens()}\nTotal: R\${$carrinho1->valorTotal()}";

echo "\n\nTestando remover produto que não está no carrinho...\n";
if ($carrinho1->removerProduto("P999"))
    echo "Produto removido!";
else
    echo "Produto não encontrado no carrinho!";

echo "\n\nTestando produto com preço negativo...";
try {
    $produto4 = new Produto("Monitor", -100, "P004");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando produto sem nome...";
try {
    $produto5 = new Produto("", 50, "P005");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
