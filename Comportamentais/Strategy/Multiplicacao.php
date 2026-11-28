<?php

declare(strict_types=1);

require_once __DIR__ . '/Operacao.php';

class Multiplicacao implements Operacao
{
    public function calcular(float $a, float $b): float
    {
        return $a * $b;
    }
}
