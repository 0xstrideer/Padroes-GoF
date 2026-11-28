<?php

declare(strict_types=1);

require_once __DIR__ . '/Expressao.php';

/**
 * Expressão não terminal: combina outras expressões.
 */
class Soma implements Expressao
{
    public function __construct(
        private Expressao $esquerda,
        private Expressao $direita,
    ) {
    }

    public function interpretar(): int
    {
        return $this->esquerda->interpretar() + $this->direita->interpretar();
    }

    public function __toString(): string
    {
        return "({$this->esquerda} + {$this->direita})";
    }
}
