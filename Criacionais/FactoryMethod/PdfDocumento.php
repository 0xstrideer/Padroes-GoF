<?php

declare(strict_types=1);

require_once __DIR__ . '/Documento.php';

class PdfDocumento implements Documento
{
    public function abrir(): void
    {
        echo 'Abrindo documento PDF' . PHP_EOL;
    }
}
