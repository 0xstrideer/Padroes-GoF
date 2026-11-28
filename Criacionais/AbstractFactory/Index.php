<?php

declare(strict_types=1);

require_once __DIR__ . '/FabricaApple.php';
require_once __DIR__ . '/FabricaSamsung.php';

// O cliente só conhece a interface da fábrica, não as classes concretas.
function exibirDispositivos(FabricaDispositivos $fabrica): void
{
    echo $fabrica->criarSmartphone()->getDescricao() . PHP_EOL;
    echo $fabrica->criarLaptop()->getDescricao() . PHP_EOL;
}

echo 'Dispositivos Apple:' . PHP_EOL;
exibirDispositivos(new FabricaApple());

echo PHP_EOL . 'Dispositivos Samsung:' . PHP_EOL;
exibirDispositivos(new FabricaSamsung());
