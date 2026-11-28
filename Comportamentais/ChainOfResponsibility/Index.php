<?php

declare(strict_types=1);

require_once __DIR__ . '/AtendenteNivel1.php';
require_once __DIR__ . '/AtendenteNivel2.php';
require_once __DIR__ . '/AtendenteNivel3.php';

$suporte = new AtendenteNivel1();
$suporte->setProximo(new AtendenteNivel2())
        ->setProximo(new AtendenteNivel3());

$problemas = ['problema simples', 'problema técnico', 'problema complexo', 'problema desconhecido'];

foreach ($problemas as $problema) {
    echo PHP_EOL . "Chamado: {$problema}" . PHP_EOL;
    $suporte->tratar($problema);
}
