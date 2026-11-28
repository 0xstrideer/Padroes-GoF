<?php

declare(strict_types=1);

/**
 * "Foto" imutável do estado do Editor em um momento.
 */
final class Memento
{
    public function __construct(public readonly string $texto)
    {
    }
}
