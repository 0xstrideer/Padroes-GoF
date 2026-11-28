<?php

declare(strict_types=1);

require_once __DIR__ . '/Observador.php';

class Assinante implements Observador
{
    public function __construct(private string $nome)
    {
    }

    public function atualizar(string $noticia): void
    {
        echo "  {$this->nome} recebeu: {$noticia}" . PHP_EOL;
    }
}
