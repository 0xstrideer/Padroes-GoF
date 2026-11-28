<?php

declare(strict_types=1);

require_once __DIR__ . '/Documento.php';

class WordDocumento implements Documento
{
    public function abrir(): void
    {
        echo 'Abrindo documento Word' . PHP_EOL;
    }
}
