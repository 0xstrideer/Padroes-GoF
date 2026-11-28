<?php

declare(strict_types=1);

require_once __DIR__ . '/Forma.php';

class Circulo extends Forma
{
    public function desenhar(): void
    {
        echo "Desenhando um círculo {$this->cor->getNome()}" . PHP_EOL;
    }
}
