<?php

declare(strict_types=1);

interface Expressao
{
    public function interpretar(): int;

    public function __toString(): string;
}
