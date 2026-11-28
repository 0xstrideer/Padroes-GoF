<?php

declare(strict_types=1);

/**
 * Flyweight: estado intrínseco (compartilhado e imutável).
 */
class Fonte
{
    public function __construct(
        public readonly string $nome,
        public readonly int $tamanho,
    ) {
    }
}
