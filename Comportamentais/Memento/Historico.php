<?php

declare(strict_types=1);

require_once __DIR__ . '/Editor.php';

/**
 * Caretaker: guarda os mementos sem olhar o conteúdo deles.
 */
class Historico
{
    /** @var Memento[] */
    private array $mementos = [];

    public function __construct(private Editor $editor)
    {
    }

    public function salvar(): void
    {
        $this->mementos[] = $this->editor->salvar();
    }

    public function desfazer(): void
    {
        $memento = array_pop($this->mementos);

        if ($memento !== null) {
            $this->editor->restaurar($memento);
        }
    }
}
