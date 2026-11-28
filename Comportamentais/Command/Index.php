<?php

declare(strict_types=1);

require_once __DIR__ . '/AcenderLampada.php';
require_once __DIR__ . '/ApagarLampada.php';
require_once __DIR__ . '/ControleRemoto.php';

$lampada = new Lampada();
$controle = new ControleRemoto();

echo 'Pressionando "acender":' . PHP_EOL;
$controle->pressionar(new AcenderLampada($lampada));

echo PHP_EOL . 'Pressionando "apagar":' . PHP_EOL;
$controle->pressionar(new ApagarLampada($lampada));

echo PHP_EOL . 'Desfazendo a última ação:' . PHP_EOL;
$controle->desfazer();
