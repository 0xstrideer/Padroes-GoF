<?php

declare(strict_types=1);

require_once __DIR__ . '/Arquivo.php';
require_once __DIR__ . '/Pasta.php';

$fotos = (new Pasta('fotos'))
    ->adicionar(new Arquivo('praia.jpg', 2048))
    ->adicionar(new Arquivo('aniversario.png', 1024));

$documentos = (new Pasta('documentos'))
    ->adicionar(new Arquivo('curriculo.pdf', 300))
    ->adicionar(new Arquivo('notas.txt', 4));

$raiz = (new Pasta('home'))
    ->adicionar($documentos)
    ->adicionar($fotos)
    ->adicionar(new Arquivo('.bashrc', 1));

// Arquivo e Pasta são tratados da mesma forma pelo cliente.
$raiz->exibir();
