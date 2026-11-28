<?php

declare(strict_types=1);

abstract class Atendente
{
    private ?Atendente $proximo = null;

    /**
     * Define o próximo da corrente e o retorna, permitindo encadear: a->setProximo(b)->setProximo(c).
     */
    public function setProximo(Atendente $proximo): Atendente
    {
        $this->proximo = $proximo;
        return $proximo;
    }

    public function tratar(string $problema): void
    {
        if ($this->podeResolver($problema)) {
            echo static::class . ": resolvi o '{$problema}'" . PHP_EOL;
            return;
        }

        if ($this->proximo === null) {
            echo static::class . ": ninguém na corrente conseguiu resolver o '{$problema}'" . PHP_EOL;
            return;
        }

        echo static::class . ': encaminhando...' . PHP_EOL;
        $this->proximo->tratar($problema);
    }

    abstract protected function podeResolver(string $problema): bool;
}
