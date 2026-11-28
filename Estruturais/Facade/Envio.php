<?php

declare(strict_types=1);

class Envio
{
    public function enviar(string $produto, int $quantidade): void
    {
        echo "Enviando {$quantidade} unidade(s) de {$produto}..." . PHP_EOL;
    }
}
