<?php

declare(strict_types=1);

/**
 * Interface comum para folhas (Arquivo) e grupos (Pasta).
 */
interface Componente
{
    public function getTamanho(): int;

    public function exibir(int $nivel = 0): void;
}
