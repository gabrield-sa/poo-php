<?php


// Nome: Gabriel Oliveira Dall Agnol Sá
// RA: 2197919
// Turma: B
// Disciplina: Programação Orientada a Objetos
 


require_once __DIR__ . '/vendor/autoload.php';

use App\Retangulo;
use App\ContaBancaria;
use App\Aluno;
use App\CarteiraDigital;
use App\PersonagemRPG;
use App\PetVirtual;
use App\ProdutoEstoque;
use App\TermostatoInteligente;
use App\ConfiguracaoJogo;
use App\DroneEntrega;

//Exercicio 1
echo "-----Exercício 1-----\n";
$retangulo1 = new Retangulo(8, 5);
echo "Área: {$retangulo1->area()}\nPerímetro: {$retangulo1->perimetro()}\n";
if ($retangulo1->ehQuadrado())
    echo "É um quadrado!\n";
else
    echo "Não é um quadrado!\n";
$retangulo1->redimensionar(11, 7);
echo "\nÁrea: {$retangulo1->area()}\nPerímetro: {$retangulo1->perimetro()}\n";
if ($retangulo1->ehQuadrado())
    echo "É um quadrado!\n";
else
    echo "Não é um quadrado!\n";

echo "\nTESTANDO VALOR NEGATIVO:\n";
try {
    $retangulo1->redimensionar(-1, 4);
} catch (\InvalidArgumentException $e) {
    echo "{$e->getMessage()}\n";
}

echo PHP_EOL;
$retangulo2 = new Retangulo(12, 3);
echo "Área: {$retangulo2->area()}\nPerímetro: {$retangulo2->perimetro()}\n";
if ($retangulo2->ehQuadrado())
    echo "É um quadrado!\n";
else
    echo "Não é um quadrado!\n";
$retangulo2->redimensionar(7, 11);
echo "\nÁrea: {$retangulo2->area()}\nPerímetro: {$retangulo2->perimetro()}\n";
if ($retangulo2->ehQuadrado())
    echo "É um quadrado!\n";
else
    echo "Não é um quadrado!\n";


echo PHP_EOL;
$retangulo3 = new Retangulo(6, 9);
echo "Área: {$retangulo3->area()}\nPerímetro: {$retangulo3->perimetro()}\n";
if ($retangulo3->ehQuadrado())
    echo "É um quadrado!\n";
else
    echo "Não é um quadrado!\n";
$retangulo3->redimensionar(15, 2);
echo "\nÁrea: {$retangulo3->area()}\nPerímetro: {$retangulo3->perimetro()}\n";
if ($retangulo3->ehQuadrado())
    echo "É um quadrado!\n\n";
else
    echo "Não é um quadrado!\n\n";



// Exercicio 2
echo "-----Exercício 2-----\n";
$conta1 = new ContaBancaria('Gabriel', 1000);
echo "Saldo: R\${$conta1->consultarSaldo()}\n";
$conta1->depositar(330);
echo "Saldo: R\${$conta1->consultarSaldo()}\n";
$conta1->sacar(620);
echo "Saldo: R\${$conta1->consultarSaldo()}\n\n";


echo PHP_EOL;
$conta2 = new ContaBancaria('João', 1600);
echo "Saldo: R\${$conta2->consultarSaldo()}\n";
$conta2->depositar(1200);
echo "Saldo: R\${$conta2->consultarSaldo()}\n";
$conta2->sacar(2000);
echo "Saldo: R\${$conta2->consultarSaldo()}\n\n";

echo "TESTANDO COM VALOR NEGATIVO:\n";
try {
    $conta1->depositar(-7);
} catch (\InvalidArgumentException $e) {
    echo "{$e->getMessage()}";
}

echo "\n\nTESTANDO SAQUE MAIOR QUE SALDO:\n";
try {
    $conta1->sacar(10000);
} catch (\InvalidArgumentException $e) {
    echo "{$e->getMessage()}";
}


// Exercicio 3
echo "\n\n-----Exercício 3-----\n";
$aluno1 = new Aluno('Gabriel', '2197919');
$aluno1->adicionarNota(8);
$aluno1->adicionarNota(7.5);
$aluno1->adicionarNota(9);
echo $aluno1->resumo();

echo "\n\n";
$aluno2 = new Aluno('Maria', '2201543');
$aluno2->adicionarNota(5);
$aluno2->adicionarNota(6);
$aluno2->adicionarNota(5.5);
echo $aluno2->resumo();

echo "\n\n";
$aluno3 = new Aluno('João', '2198877');
$aluno3->adicionarNota(3);
$aluno3->adicionarNota(4.5);
$aluno3->adicionarNota(2);
echo $aluno3->resumo();

echo "\n\nTESTANDO NOTA MENOR QUE 0:";
try {
    $aluno3->adicionarNota(-1);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}


// Exercicio 4
echo "\n\n-----Exercício 4-----\n";
$produto1 = new ProdutoEstoque("Notebook Gamer", 4500, 10);
echo $produto1->descricao();
$produto1->aplicarDesconto(10);
$produto1->repor(5);
$produto1->reservar(7);
echo "\n\n" . $produto1->descricao();

echo "\n\n";
$produto2 = new ProdutoEstoque("Camiseta", 49.9, 100);
echo $produto2->descricao();
$produto2->aplicarDesconto(20);
$produto2->repor(30);
$produto2->reservar(40);
echo "\n\n" . $produto2->descricao();

echo "\n\nTENTANDO DESCONTO MAIOR QUE 50";
try {
    $produto2->aplicarDesconto(55);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTENTANDO RESERVAR MAIS DO QUE ESTOQUE";
try {
    $produto2->reservar(1000);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}


// Exercício 5
echo "\n\n-----Exercício 5-----\n";
$termo1 = new TermostatoInteligente(22, 25, true);
echo $termo1->acaoNecessaria();
$termo1->atualizarTemperaturaAtual(25);
echo "\n" . $termo1->acaoNecessaria();
$termo1->atualizarTemperaturaAtual(27);
echo "\n" . $termo1->acaoNecessaria();
$termo1->desligar();
echo "\n" . $termo1->acaoNecessaria();

echo "\n\nTENTANDO TEMPERATURA ALVO MAIOR QUE O LIMITE:";
try {
    $termo1->definirTemperaturaAlvo(100);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}



// Exercício 6
echo "\n\n-----Exercício 6-----\n";
$personagem1 = new PersonagemRPG('Gabriel', 250);
echo "\n" . $personagem1->status();
$personagem1->sofrerDano(100);
echo "\n\nDano sofrido: 100\n\n" . $personagem1->status();
$personagem1->curar(50);
echo "\n\nVida curada: 50\n\n" . $personagem1->status();
echo "\n\nDano do ataque: " . $personagem1->executarAtaque(60, 150);


echo "\n\n";
$personagem2 = new PersonagemRPG('Eneas', 500);
echo "\n" . $personagem2->status();
$personagem2->sofrerDano(220);
echo "\n\nDano sofrido: 220\n\n" . $personagem2->status();
$personagem2->curar(200);
echo "\n\nVida curada: 200\n\n" . $personagem2->status();
echo "\n\nDano do ataque: " . $personagem2->executarAtaque(80, 300);

echo "\n\nTESTANDO ATAQUE SEM ENERGIA:";
try {
    $personagem2->executarAtaque(1000, 1000);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTESTANDO CURA ACIMA DA VIDA MÁXIMA:";
try {
    $personagem2->curar(1000);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTESTANDO PERSONAGEM COM 0 DE VIDA:";
$personagem2->sofrerDano(1000);
try {
    echo $personagem2->executarAtaque(50, 100);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

// Exercício 7
echo "\n\n-----Exercício 7-----\n";
$pet = new PetVirtual('Dodo');
echo $pet->status();

echo "\n\nAlimentando...\n";
$pet->alimentar();
echo "\n" . $pet->status();

echo "\n\nBrincando...\n";
$pet->brincar();
echo "\n" . $pet->status();

echo "\n\nDormindo...\n";
$pet->dormir();
echo "\n" . $pet->status();

echo "\n\nBrincando novamente...\n";
$pet->brincar();
echo "\n" . $pet->status();

echo "\n\nBrincando mais uma vez...\n";
$pet->brincar();
echo "\n" . $pet->status();

echo "\n\nBrincando mais uma vez (testando limite de energia)...\n";
$pet->brincar();
echo "\n" . $pet->status();


// Exercicio 8
echo "\n\n-----Exercício 8-----\n";
$carteira = new CarteiraDigital('Gabriel', 3000, 2000);
echo $carteira->resumo();

echo "\n\nRecebendo 400...\n\n";
$carteira->receber(400);
echo $carteira->resumo();

echo "\n\nPagando 500 via Pix...\n\n";
$carteira->pagarPix(500);
echo $carteira->resumo();

echo "\n\nIniciando novo dia...\n\n";
$carteira->iniciarNovoDia();
echo $carteira->resumo();

echo "\n\nTentando pagar 5000 (acima do saldo)...\n";
try {
    $carteira->pagarPix(5000);
} catch (InvalidArgumentException $e) {
    echo "{$e->getMessage()}";
}
echo "\n\n" . $carteira->resumo();

echo "\n\nTentando pagar 2600 (ultrapassa o limite diário)...\n";
try {
    $carteira->pagarPix(2600);
} catch (InvalidArgumentException $e) {
    echo "{$e->getMessage()}";
}
echo "\n\n" . $carteira->resumo();


// Exercicio 9
echo "\n\n-----Exercício 9-----\n";
$original = new ConfiguracaoJogo(50, 'normal', true);
$atalho = $original;

$atalho->alterarVolume(70);
echo "Atalho:\n" . $atalho->resumo();
echo "\n\nOriginal:\n" . $original->resumo();

echo "\n\nComparando...\n";
$comp = $original === $atalho;
echo $comp; # resultado = 1, ou seja, true

$copia = clone $original;
$copia->alterarDificuldade('facil');
echo "\n\nCopia:\n" . $copia->resumo();
echo "\n\nOriginal:\n" . $original->resumo();

echo "\n\nComparando...\n";
$comp2 = $original === $copia;
echo $comp2; # resultado = '' (string vazia), ou seja, false


// Exercicio 10
echo "\n\n-----Exercício 10-----\n";
$drone1 = new DroneEntrega('DR-001', 5);
echo $drone1->status();

echo "\n\nCarregando pacote de 3kg...\n";
$drone1->carregarPacote(3);
echo "\n" . $drone1->status();

echo "\n\nDecolando 10km...\n";
$drone1->decolar(10);
echo "\n" . $drone1->status();

echo "\n\nFinalizando entrega...\n";
$drone1->finalizarEntrega();
echo "\n" . $drone1->status();

echo "\n\nTESTANDO CARGA ACIMA DA CAPACIDADE:";
try {
    $drone1->carregarPacote(10);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTESTANDO DECOLAGEM SEM PACOTE:";
try {
    $drone1->decolar(5);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nTESTANDO DISTÂNCIA QUE EXIGE MAIS BATERIA DO QUE O DISPONÍVEL:";
$drone1->carregarPacote(2);
try {
    $drone1->decolar(100);
} catch (\InvalidArgumentException $e) {
    echo "\n{$e->getMessage()}";
}

echo "\n\nRecarregando o drone...\n";
$drone1->recarregar();
echo "\n" . $drone1->status();

echo "\n\nOperando novamente após recarga...\n";
$drone1->carregarPacote(2);
$drone1->decolar(5);
echo "\n" . $drone1->status();
$drone1->finalizarEntrega();
echo "\n\n" . $drone1->status();

echo "\n\n";
$drone2 = new DroneEntrega('DR-002', 15);
$drone2->carregarPacote(12);
$drone2->decolar(20);
echo $drone2->status();