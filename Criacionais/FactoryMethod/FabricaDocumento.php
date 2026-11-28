<?php

declare(strict_types=1);

require_once __DIR__ . '/Documento.php';

abstract class FabricaDocumento
{
    /**
     * O "factory method": cada subclasse decide qual Documento criar.
     */
    abstract protected function criarDocumento(): Documento;

    public function abrirDocumento(): void
    {
        $this->criarDocumento()->abrir();
    }
}
