<?php

declare(strict_types=1);

require_once __DIR__ . '/Smartphone.php';
require_once __DIR__ . '/Laptop.php';

/**
 * Fábrica abstrata: cria uma "família" de produtos relacionados.
 */
interface FabricaDispositivos
{
    public function criarSmartphone(): Smartphone;

    public function criarLaptop(): Laptop;
}
