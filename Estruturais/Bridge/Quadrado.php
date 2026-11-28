<?php

declare(strict_types=1);

require_once __DIR__ . '/Forma.php';

class Quadrado extends Forma
{
    public function desenhar(): void
    {
        echo "Desenhando um quadrado {$this->cor->getNome()}" . PHP_EOL;
    }
}
