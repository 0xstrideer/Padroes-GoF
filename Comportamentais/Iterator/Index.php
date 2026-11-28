<?php

declare(strict_types=1);

require_once __DIR__ . '/Biblioteca.php';

$biblioteca = new Biblioteca();
$biblioteca->adicionar(new Livro('O Senhor dos Anéis'));
$biblioteca->adicionar(new Livro('Dom Quixote'));
$biblioteca->adicionar(new Livro('O Pequeno Príncipe'));
$biblioteca->adicionar(new Livro('1984'));

// O cliente percorre a coleção sem saber como ela é armazenada por dentro.
foreach ($biblioteca as $posicao => $livro) {
    echo ($posicao + 1) . ". {$livro->titulo}" . PHP_EOL;
}
