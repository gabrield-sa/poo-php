<?php

namespace App;

use InvalidArgumentException;

class PacoteEntrega
{
    private string $status = 'Aguardando';
    private int $tentativas = 0;

    public function __construct(
        public string $codigo,
        public string $destino
    ) {
        if (trim($codigo) == '')
            throw new InvalidArgumentException('Código não pode ser vazio!');
        if (trim($destino) == '')
            throw new InvalidArgumentException('Destino não pode ser vazio!');
    }

    public function sairParaEntrega(): bool
    {
        if ($this->status != 'Aguardando' && $this->status != 'Falha na entrega')
            return false;

        $this->status = 'Saiu para entrega';
        $this->tentativas++;
        return true;
    }

    public function registrarFalha(): bool
    {
        if ($this->status != 'Saiu para entrega')
            return false;

        if ($this->tentativas == 3){
            $this->status = 'Devolução';
            return true;
        }
        
        $this->status = 'Falha na entrega';
        return true;
    }

    public function confirmarEntrega(): bool
    {
        if ($this->status != 'Saiu para entrega')
            return false;

        $this->status = 'Entregue';
        return true;
    }

    public function statusAtual(): string
    {
        return "Status: {$this->status}\nTentativas: {$this->tentativas}";
    }
}