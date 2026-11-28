<?php

declare(strict_types=1);

require_once __DIR__ . '/Numero.php';
require_once __DIR__ . '/Soma.php';
require_once __DIR__ . '/Subtracao.php';

// Árvore que representa a expressão: (5 + 3) - (10 - 4)
$expressao = new Subtracao(
    new Soma(new Numero(5), new Numero(3)),
    new Subtracao(new Numero(10), new Numero(4)),
);

echo $expressao . ' = ' . $expressao->interpretar() . PHP_EOL;
