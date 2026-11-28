<?php

declare(strict_types=1);

require_once __DIR__ . '/Pagina.php';

class PaginaReal implements Pagina
{
    public function __construct(private string $conteudo)
    {
        echo '(carregando página real...)' . PHP_EOL;
    }

    public function exibir(): void
    {
        echo "Conteúdo da página: {$this->conteudo}" . PHP_EOL;
    }
}
