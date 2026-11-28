<?php

declare(strict_types=1);

require_once __DIR__ . '/Memento.php';

/**
 * Originador: o objeto cujo estado queremos salvar e restaurar.
 */
class Editor
{
    private string $texto = '';

    public function escrever(string $texto): void
    {
        $this->texto .= $texto;
    }

    public function getTexto(): string
    {
        return $this->texto;
    }

    public function salvar(): Memento
    {
        return new Memento($this->texto);
    }

    public function restaurar(Memento $memento): void
    {
        $this->texto = $memento->texto;
    }
}
