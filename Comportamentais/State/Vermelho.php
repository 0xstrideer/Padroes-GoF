<?php

declare(strict_types=1);

require_once __DIR__ . '/Estado.php';

class Vermelho implements Estado
{
    public function getNome(): string
    {
        return 'Vermelho (pare)';
    }

    public function proximo(): Estado
    {
        return new Verde();
    }
}
