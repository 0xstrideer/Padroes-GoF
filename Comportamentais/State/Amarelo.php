<?php

declare(strict_types=1);

require_once __DIR__ . '/Estado.php';

class Amarelo implements Estado
{
    public function getNome(): string
    {
        return 'Amarelo (atenção)';
    }

    public function proximo(): Estado
    {
        return new Vermelho();
    }
}
