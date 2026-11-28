<?php

declare(strict_types=1);

require_once __DIR__ . '/Dispositivo.php';

class Laptop implements Dispositivo
{
    public function __construct(
        private string $modelo,
        private string $memoriaRam,
    ) {
    }

    public function getDescricao(): string
    {
        return "Laptop {$this->modelo} com {$this->memoriaRam} de memória RAM";
    }
}
