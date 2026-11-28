<?php

declare(strict_types=1);

require_once __DIR__ . '/FabricaDispositivos.php';

class FabricaApple implements FabricaDispositivos
{
    public function criarSmartphone(): Smartphone
    {
        return new Smartphone('iPhone 14', 6.1);
    }

    public function criarLaptop(): Laptop
    {
        return new Laptop('MacBook Pro', '16GB');
    }
}
