<?php

declare(strict_types=1);

require_once __DIR__ . '/Fonte.php';

/**
 * Guarda o estado extrínseco (símbolo e posição) e só uma referência à Fonte compartilhada.
 */
class Caractere
{
    public function __construct(
        private string $simbolo,
        private int $x,
        private int $y,
        private Fonte $fonte,
    ) {
    }

    public function exibir(): void
    {
        echo "'{$this->simbolo}' em ({$this->x}, {$this->y}) com {$this->fonte->nome} {$this->fonte->tamanho}pt" . PHP_EOL;
    }
}
