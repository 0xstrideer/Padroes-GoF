<?php

declare(strict_types=1);

require_once __DIR__ . '/Estado.php';

class Verde implements Estado
{
    public function getNome(): string
    {
        return 'Verde (pode passar)';
    }

    public function proximo(): Estado
    {
        return new Amarelo();
    }
}
