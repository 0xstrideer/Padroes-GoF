<?php

declare(strict_types=1);

require_once __DIR__ . '/Comando.php';
require_once __DIR__ . '/Lampada.php';

class AcenderLampada implements Comando
{
    public function __construct(private Lampada $lampada)
    {
    }

    public function executar(): void
    {
        $this->lampada->acender();
    }

    public function desfazer(): void
    {
        $this->lampada->apagar();
    }
}
