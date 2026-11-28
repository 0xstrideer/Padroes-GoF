<?php

declare(strict_types=1);

require_once __DIR__ . '/Bebida.php';

class Cha extends Bebida
{
    protected function adicionarIngrediente(): void
    {
        echo 'Colocando o sachê de chá...' . PHP_EOL;
    }

    protected function adicionarComplementos(): void
    {
        echo 'Adicionando limão...' . PHP_EOL;
    }
}
