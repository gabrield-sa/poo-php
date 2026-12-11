<?php

namespace App;

class Mago extends Personagem
{
    public function lancarMagia(): string
    {
        if (!$this->gastarEnergia(35)) {
            return $this->getNome() . ' está sem energia para lançar magia!';
        }

        return $this->getNome() . ' lançou magia!';
    }
}