<?php

declare(strict_types=1);

require_once __DIR__ . '/Verde.php';
require_once __DIR__ . '/Amarelo.php';
require_once __DIR__ . '/Vermelho.php';

/**
 * Contexto: o comportamento muda conforme o estado atual, sem if/else ou switch.
 */
class Semaforo
{
    private Estado $estado;

    public function __construct()
    {
        $this->estado = new Verde();
    }

    public function avancar(): void
    {
        $this->estado = $this->estado->proximo();
    }

    public function getEstado(): string
    {
        return $this->estado->getNome();
    }
}
