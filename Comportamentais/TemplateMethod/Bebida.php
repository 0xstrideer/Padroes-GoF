<?php

declare(strict_types=1);

abstract class Bebida
{
    /**
     * O "template method": define a ordem dos passos e não pode ser sobrescrito.
     */
    final public function preparar(): void
    {
        $this->ferverAgua();
        $this->adicionarIngrediente();
        $this->despejarNoCopo();
        $this->adicionarComplementos();
    }

    private function ferverAgua(): void
    {
        echo 'Fervendo a água...' . PHP_EOL;
    }

    private function despejarNoCopo(): void
    {
        echo 'Despejando no copo...' . PHP_EOL;
    }

    // Passos que cada bebida implementa do seu jeito.
    abstract protected function adicionarIngrediente(): void;

    abstract protected function adicionarComplementos(): void;
}
