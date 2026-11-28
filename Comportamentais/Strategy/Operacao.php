<?php

declare(strict_types=1);

interface Operacao
{
    public function calcular(float $a, float $b): float;
}
