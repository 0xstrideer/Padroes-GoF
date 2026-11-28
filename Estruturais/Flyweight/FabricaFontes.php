<?php

declare(strict_types=1);

require_once __DIR__ . '/Fonte.php';

/**
 * Garante que cada combinação nome + tamanho exista uma única vez.
 */
class FabricaFontes
{
    /** @var array<string, Fonte> */
    private array $fontes = [];

    public function obter(string $nome, int $tamanho): Fonte
    {
        $chave = "{$nome}-{$tamanho}";

        return $this->fontes[$chave] ??= new Fonte($nome, $tamanho);
    }

    public function totalCriadas(): int
    {
        return count($this->fontes);
    }
}
