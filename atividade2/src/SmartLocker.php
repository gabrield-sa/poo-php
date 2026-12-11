<?php

namespace App;

use InvalidArgumentException;

class SmartLocker
{
    private string $identificacao= '';
    private int $codigoRetirada;
    private bool $disponibilidade = true;
    private bool $bloqueado = false;
    private int $tentativas = 0;

    private string $codAdmin = 'admin123';

    public function __construct (
        private string $compartimento
    ) {
        if (trim($compartimento) == '')
            throw new InvalidArgumentException('Nome do compartimento não pode ser vazio!');
    }

    public function ReceberPacote(string $pacote, int $codigo): bool
    {
        if (trim($pacote) == '')
            throw new InvalidArgumentException('Nome do pacote não pode ser vazio!');
        
        if ($this->disponibilidade == false)
            return false;

        $this->disponibilidade = false;
        $this->identificacao = $pacote;
        $this->codigoRetirada = $codigo;
        return true;
    }

    public function RetirarPacote(int $codigo): bool
    {
        if ($this->disponibilidade == true)
            return false;

        if ($this->bloqueado == true)
            return false;

        $this->tentativas++;
    
        if ($codigo == $this->codigoRetirada){
            $this->disponibilidade = true;
            $this->codigoRetirada = 0;
            $this->identificacao = '';
            $this->tentativas = 0;

            return true;            
        }

        if ($this->tentativas == 3){
            $this->bloqueado = true;
            }
        return false;
    }

    public function desbloquearPacote(string $codigo): bool
    {
        if ($codigo == $this->codAdmin){
            $this->bloqueado = false;
            $this->tentativas = 0;
            return true;
        }

        return false; 
    }

    public function resumo(): string
    {
        if (trim($this->identificacao) == '')
            return "Compartimento: {$this->compartimento}\nSituação: Disponível";

        if ($this->bloqueado)
            return "Compartimento: {$this->compartimento}\nIdentificação: {$this->identificacao}\nDisponibilidade: Indisponível\nSituação: Bloqueado";

        return "Compartimento: {$this->compartimento}\nIdentificação: {$this->identificacao}\nDisponibilidade: Indisponível\nSituação: Desbloqueado";
    }
}