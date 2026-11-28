<?php

declare(strict_types=1);

/**
 * Receptor: quem realmente sabe fazer o trabalho.
 */
class Lampada
{
    public function acender(): void
    {
        echo 'Lâmpada acesa!' . PHP_EOL;
    }

    public function apagar(): void
    {
        echo 'Lâmpada apagada!' . PHP_EOL;
    }
}
