<?php

declare(strict_types=1);

require_once __DIR__ . '/PaginaReal.php';

/**
 * Proxy: controla o acesso à PaginaReal e só a cria quando realmente necessário.
 */
class PaginaProxy implements Pagina
{
    private ?PaginaReal $paginaReal = null;

    public function __construct(private bool $usuarioAutenticado)
    {
    }

    public function exibir(): void
    {
        if (!$this->usuarioAutenticado) {
            echo 'Acesso negado: usuário não autenticado!' . PHP_EOL;
            return;
        }

        $this->paginaReal ??= new PaginaReal('Conteúdo protegido');
        $this->paginaReal->exibir();
    }
}
