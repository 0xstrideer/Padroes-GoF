<?php

declare(strict_types=1);

require_once __DIR__ . '/Cafe.php';
require_once __DIR__ . '/Cha.php';

echo 'Preparando café:' . PHP_EOL;
(new Cafe())->preparar();

echo PHP_EOL . 'Preparando chá:' . PHP_EOL;
(new Cha())->preparar();
