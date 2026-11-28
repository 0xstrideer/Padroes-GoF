<?php

declare(strict_types=1);

require_once __DIR__ . '/IteradorLivros.php';

/**
 * Coleção: guarda os livros, mas delega o "como percorrer" para o IteradorLivros.
 */
class Biblioteca implements IteratorAggregate
{
    /** @var Livro[] */
    private array $livros = [];

    public function adicionar(Livro $livro): void
    {
        $this->livros[] = $livro;
    }

    public function getIterator(): IteradorLivros
    {
        return new IteradorLivros($this->livros);
    }
}
