<?php

declare(strict_types=1);

require_once __DIR__ . '/FabricaDispositivos.php';

class FabricaSamsung implements FabricaDispositivos
{
    public function criarSmartphone(): Smartphone
    {
        return new Smartphone('Galaxy S21', 6.2);
    }

    public function criarLaptop(): Laptop
    {
        return new Laptop('Galaxy Book', '8GB');
    }
}
