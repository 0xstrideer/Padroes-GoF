<?php

declare(strict_types=1);

require_once __DIR__ . '/Cor.php';

class Azul implements Cor
{
    public function getNome(): string
    {
        return 'azul';
    }
}
