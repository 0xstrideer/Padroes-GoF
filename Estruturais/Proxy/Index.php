<?php

declare(strict_types=1);

require_once __DIR__ . '/PaginaProxy.php';

echo 'Usuário autenticado:' . PHP_EOL;
$pagina = new PaginaProxy(usuarioAutenticado: true);
$pagina->exibir();
$pagina->exibir(); // a página real já foi criada, não carrega de novo

echo PHP_EOL . 'Usuário não autenticado:' . PHP_EOL;
(new PaginaProxy(usuarioAutenticado: false))->exibir();
