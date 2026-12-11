<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Bicicleta;
use App\Carro;
use App\Motocicleta;

function moeda(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

$carro = new Carro(4, 'C001', 'Fiat Argo', 100);
$moto = new Motocicleta(160, 'M001', 'Honda CG', 60);
$bicicleta = new Bicicleta('urbana', 'B001', 'Caloi City', 40);

$veiculos = [$carro, $moto, $bicicleta];

echo '=== Cotação de 3 dias ===' . PHP_EOL;

foreach ($veiculos as $veiculo) {
    echo $veiculo->descricao() . PHP_EOL;
    echo 'Total: ' . moeda($veiculo->cotar(3)) . PHP_EOL . PHP_EOL;
}

echo '=== Bicicleta: 6 dias x 7 dias ===' . PHP_EOL;
echo $bicicleta->descricao() . PHP_EOL;
echo '6 dias: ' . moeda($bicicleta->cotar(6)) . PHP_EOL;
echo '7 dias: ' . moeda($bicicleta->cotar(7)) . ' (com 10% de desconto)' . PHP_EOL . PHP_EOL;

echo '=== Dias inválidos ===' . PHP_EOL;

try {
    echo moeda($carro->cotar(0)) . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Erro (0 dias): ' . $e->getMessage() . PHP_EOL;
}

try {
    echo moeda($moto->cotar(-2)) . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Erro (-2 dias): ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . '=== Cadastro com diária inválida ===' . PHP_EOL;

try {
    $invalido = new Carro(4, 'C002', 'VW Gol', 0);
} catch (InvalidArgumentException $e) {
    echo 'Erro: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . '=== Dados após as cotações ===' . PHP_EOL;

foreach ($veiculos as $veiculo) {
    echo $veiculo->getCodigo() . ' - ' . $veiculo->getModelo()
        . ' - diária: ' . moeda($veiculo->getDiaria()) . PHP_EOL;
}
