<?php

declare(strict_types=1);

require_once __DIR__ . '/Semaforo.php';

$semaforo = new Semaforo();

for ($i = 0; $i < 4; $i++) {
    echo 'Semáforo: ' . $semaforo->getEstado() . PHP_EOL;
    $semaforo->avancar();
}
