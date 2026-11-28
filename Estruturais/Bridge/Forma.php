<?php

declare(strict_types=1);

require_once __DIR__ . '/Cor.php';

/**
 * Lado da "abstração" da ponte: toda forma tem uma cor, mas não sabe qual.
 */
abstract class Forma
{
    public function __construct(protected Cor $cor)
    {
    }

    abstract public function desenhar(): void;
}
