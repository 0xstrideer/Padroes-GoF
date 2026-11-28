<?php

declare(strict_types=1);

require_once __DIR__ . '/Componente.php';

class Pasta implements Componente
{
    /** @var Componente[] */
    private array $itens = [];

    public function __construct(private string $nome)
    {
    }

    public function adicionar(Componente $componente): static
    {
        $this->itens[] = $componente;
        return $this;
    }

    public function getTamanho(): int
    {
        // A pasta repassa a chamada para os filhos, sejam arquivos ou outras pastas.
        return array_sum(array_map(fn (Componente $item) => $item->getTamanho(), $this->itens));
    }

    public function exibir(int $nivel = 0): void
    {
        echo str_repeat('  ', $nivel) . "+ {$this->nome}/ ({$this->getTamanho()} KB)" . PHP_EOL;

        foreach ($this->itens as $item) {
            $item->exibir($nivel + 1);
        }
    }
}
