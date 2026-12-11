<?php
/*
 * Nome: Gabriel Oliveira Dall Agnol Sá
 * RA: 2197919
 * Turma: B
 * Disciplina: Programação Orientada a Objetos
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Veiculo;
use App\Estacionamento;

$estacionamento1 = new Estacionamento(2);
echo "Estacionamento 1 (recém-criado)\n";
$estacionamento1->consultarVeiculos();
echo "Vagas livres: " . $estacionamento1->vagasLivres();

$veiculo1 = new Veiculo("ABC1D23", "Civic", "Gabriel");
$veiculo2 = new Veiculo("XYZ9K88", "Gol", "Maria");
$veiculo3 = new Veiculo("QWE4R56", "Onix", "João");

echo "\n\nRegistrando a entrada de 2 veículos...\n";
$estacionamento1->registrarEntrada($veiculo1);
$estacionamento1->registrarEntrada($veiculo2);
$estacionamento1->consultarVeiculos();
echo "Vagas livres: " . $estacionamento1->vagasLivres();

echo "\n\nTestando entrada com estacionamento lotado...\n";
if ($estacionamento1->registrarEntrada($veiculo3))
    echo "Entrada registrada!";
else
    echo "Estacionamento lotado ou placa já registrada!";

echo "\n\nLocalizando veículo pela placa ABC1D23...\n" . $estacionamento1->localizarVeiculo("ABC1D23");

echo "\n\nLocalizando veículo pela placa inexistente...\n" . $estacionamento1->localizarVeiculo("AAA0000");

echo "\n\nRegistrando a saída do veículo ABC1D23...\n";
if ($estacionamento1->registrarSaida("ABC1D23"))
    echo "Saída registrada!";
else
    echo "Veículo não registrado!";
echo "\nVagas livres: " . $estacionamento1->vagasLivres();

echo "\n\nTestando saída de veículo não registrado...\n";
if ($estacionamento1->registrarSaida("AAA0000"))
    echo "Saída registrada!";
else
    echo "Veículo não registrado!";

echo "\n\nTestando entrada com placa repetida...\n";
$veiculo4 = new Veiculo("XYZ9K88", "Palio", "Pedro");
if ($estacionamento1->registrarEntrada($veiculo4))
    echo "Entrada registrada!";
else
    echo "Estacionamento lotado ou placa já registrada!";

echo "\n\nRegistrando a entrada do veículo QWE4R56 após a saída...\n";
if ($estacionamento1->registrarEntrada($veiculo3))
    echo "Entrada registrada!";
else
    echo "Estacionamento lotado ou placa já registrada!";
echo "\n";
$estacionamento1->consultarVeiculos();
echo "Vagas livres: " . $estacionamento1->vagasLivres();

echo "\n\nTestando veículo sem placa...";
try {
    $veiculo5 = new Veiculo("", "Fusca", "Carlos");
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTestando estacionamento sem vagas...";
try {
    $estacionamento2 = new Estacionamento(0);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}
