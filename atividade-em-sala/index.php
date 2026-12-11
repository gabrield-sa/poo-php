<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Pedido;
use App\Produtos\Cafe;
use App\Produtos\Cha;
use App\Produtos\Sanduiche;

$pedido = new Pedido();

$cafe = new Cafe('Café Expresso', 6.50, 50);
$cha = new Cha('Chá de Camomila', 5.00, 250);
$sanduiche = new Sanduiche('Misto Quente', 12.00, 'presunto e queijo');

$pedido->adicionar($cafe);
$pedido->adicionar($cha);
$pedido->adicionar($sanduiche);

echo "Itens do pedido:\n";
foreach ($pedido->getProdutos() as $produto) {
    echo "- " . $produto->getDescricao() . " - R$ " . number_format($produto->getPreco(), 2, ',', '.') . "\n";
}

echo "\nTotal: R$ " . number_format($pedido->calcularTotal(), 2, ',', '.') . "\n";

echo "\nPreparo:\n";
foreach ($pedido->prepararTodos() as $preparo) {
    echo "- " . $preparo . "\n";
}