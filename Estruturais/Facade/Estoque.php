<?php

declare(strict_types=1);

class Estoque
{
    private const LIMITE = 10;

    public function temDisponivel(string $produto, int $quantidade): bool
    {
        echo "Verificando estoque de {$produto}..." . PHP_EOL;
        return $quantidade <= self::LIMITE;
    }
}
