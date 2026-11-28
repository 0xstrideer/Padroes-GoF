<?php

declare(strict_types=1);

require_once __DIR__ . '/FabricaPdf.php';
require_once __DIR__ . '/FabricaWord.php';

$fabricas = [new FabricaPdf(), new FabricaWord()];

foreach ($fabricas as $fabrica) {
    $fabrica->abrirDocumento();
}
