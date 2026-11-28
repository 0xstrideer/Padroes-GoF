<?php

declare(strict_types=1);

require_once __DIR__ . '/Dispositivo.php';

class Smartphone implements Dispositivo
{
    public function __construct(
        private string $modelo,
        private float $tamanhoTela,
    ) {
    }

    public function getDescricao(): string
    {
        return "Smartphone {$this->modelo} com tela de {$this->tamanhoTela} polegadas";
    }
}
