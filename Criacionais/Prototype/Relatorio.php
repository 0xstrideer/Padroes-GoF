<?php

declare(strict_types=1);

require_once __DIR__ . '/Prototipo.php';

class Relatorio implements Prototipo
{
    public function __construct(
        public string $titulo,
        public string $conteudo,
    ) {
    }

    public function clonar(): static
    {
        return clone $this;
    }

    public function exibir(): void
    {
        echo "Relatório: {$this->titulo} | Conteúdo: {$this->conteudo}" . PHP_EOL;
    }
}
