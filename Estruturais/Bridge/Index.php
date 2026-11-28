<?php

declare(strict_types=1);

require_once __DIR__ . '/Circulo.php';
require_once __DIR__ . '/Quadrado.php';
require_once __DIR__ . '/Vermelho.php';
require_once __DIR__ . '/Azul.php';

// 2 formas x 2 cores = 4 combinações, sem precisar de classes como "CirculoVermelho".
$formas = [
    new Circulo(new Vermelho()),
    new Circulo(new Azul()),
    new Quadrado(new Vermelho()),
    new Quadrado(new Azul()),
];

foreach ($formas as $forma) {
    $forma->desenhar();
}
