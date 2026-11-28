<?php

declare(strict_types=1);

require_once __DIR__ . '/Computador.php';

/**
 * Monta o Computador passo a passo, com valores padrão para o que não for informado.
 */
class ComputadorBuilder
{
    private string $processador = 'Intel Core i3';
    private string $ram = '8GB';
    private string $armazenamento = '256GB SSD';
    private ?string $gpu = null;

    public function comProcessador(string $processador): static
    {
        $this->processador = $processador;
        return $this;
    }

    public function comRam(string $ram): static
    {
        $this->ram = $ram;
        return $this;
    }

    public function comArmazenamento(string $armazenamento): static
    {
        $this->armazenamento = $armazenamento;
        return $this;
    }

    public function comGpu(string $gpu): static
    {
        $this->gpu = $gpu;
        return $this;
    }

    public function build(): Computador
    {
        return new Computador($this->processador, $this->ram, $this->armazenamento, $this->gpu);
    }
}
