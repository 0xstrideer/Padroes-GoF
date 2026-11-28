<?php

declare(strict_types=1);

require_once __DIR__ . '/Livro.php';

/**
 * Iterador: sabe percorrer a coleção. Implementa a interface Iterator nativa do PHP,
 * o que permite usar a Biblioteca diretamente em um foreach.
 */
class IteradorLivros implements Iterator
{
    private int $posicao = 0;

    /**
     * @param Livro[] $livros
     */
    public function __construct(private array $livros)
    {
    }

    public function current(): Livro
    {
        return $this->livros[$this->posicao];
    }

    public function key(): int
    {
        return $this->posicao;
    }

    public function next(): void
    {
        $this->posicao++;
    }

    public function rewind(): void
    {
        $this->posicao = 0;
    }

    public function valid(): bool
    {
        return isset($this->livros[$this->posicao]);
    }
}
