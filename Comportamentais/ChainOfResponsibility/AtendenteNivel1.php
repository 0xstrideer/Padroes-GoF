<?php

declare(strict_types=1);

require_once __DIR__ . '/Atendente.php';

class AtendenteNivel1 extends Atendente
{
    protected function podeResolver(string $problema): bool
    {
        return $problema === 'problema simples';
    }
}
