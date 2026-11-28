<?php

declare(strict_types=1);

require_once __DIR__ . '/ComputadorBuilder.php';

$gamer = (new ComputadorBuilder())
    ->comProcessador('Intel Core i7')
    ->comRam('16GB')
    ->comArmazenamento('1TB SSD')
    ->comGpu('NVIDIA RTX 3080')
    ->build();

// Só altera o necessário; o resto usa os valores padrão do builder.
$escritorio = (new ComputadorBuilder())
    ->comRam('16GB')
    ->build();

echo $gamer->getDescricao() . PHP_EOL;
echo $escritorio->getDescricao() . PHP_EOL;
