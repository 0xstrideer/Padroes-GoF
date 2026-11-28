<?php

declare(strict_types=1);

require_once __DIR__ . '/Bebida.php';

class Cafe extends Bebida
{
    protected function adicionarIngrediente(): void
    {
        echo 'Passando o café no filtro...' . PHP_EOL;
    }

    protected function adicionarComplementos(): void
    {
        echo 'Adicionando açúcar e leite...' . PHP_EOL;
    }
}
