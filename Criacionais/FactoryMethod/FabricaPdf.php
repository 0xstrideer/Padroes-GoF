<?php

declare(strict_types=1);

require_once __DIR__ . '/FabricaDocumento.php';
require_once __DIR__ . '/PdfDocumento.php';

class FabricaPdf extends FabricaDocumento
{
    protected function criarDocumento(): Documento
    {
        return new PdfDocumento();
    }
}
