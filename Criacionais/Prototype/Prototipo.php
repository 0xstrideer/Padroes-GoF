<?php

declare(strict_types=1);

interface Prototipo
{
    public function clonar(): static;

    public function exibir(): void;
}
