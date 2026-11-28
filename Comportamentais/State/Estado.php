<?php

declare(strict_types=1);

interface Estado
{
    public function getNome(): string;

    /**
     * Cada estado decide qual é o próximo.
     */
    public function proximo(): Estado;
}
