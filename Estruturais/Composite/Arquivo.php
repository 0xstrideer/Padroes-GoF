<?php

declare(strict_types=1);

require_once __DIR__ . '/Componente.php';

class Arquivo implements Componente
{
    public function __construct(
        private string $nome,
        private int $tamanhoKb,
    ) {
    }

    public function getTamanho(): int
    {
        return $this->tamanhoKb;
    }

    public function exibir(int $nivel = 0): void
    {
        echo str_repeat('  ', $nivel) . "- {$this->nome} ({$this->tamanhoKb} KB)" . PHP_EOL;
    }
}
