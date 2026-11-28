<?php

declare(strict_types=1);

require_once __DIR__ . '/Expressao.php';

/**
 * Expressão terminal: não depende de outras expressões.
 */
class Numero implements Expressao
{
    public function __construct(private int $valor)
    {
    }

    public function interpretar(): int
    {
        return $this->valor;
    }

    public function __toString(): string
    {
        return (string) $this->valor;
    }
}
