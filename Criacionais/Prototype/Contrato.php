<?php

declare(strict_types=1);

require_once __DIR__ . '/Prototipo.php';

class Contrato implements Prototipo
{
    /**
     * @param string[] $clausulas
     */
    public function __construct(
        public string $partes,
        public array $clausulas,
    ) {
    }

    public function clonar(): static
    {
        return clone $this;
    }

    public function exibir(): void
    {
        echo "Contrato entre: {$this->partes} | Cláusulas: " . implode('; ', $this->clausulas) . PHP_EOL;
    }
}
