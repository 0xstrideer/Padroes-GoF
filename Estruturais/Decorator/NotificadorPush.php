<?php

declare(strict_types=1);

require_once __DIR__ . '/NotificadorDecorator.php';

class NotificadorPush extends NotificadorDecorator
{
    public function enviar(string $mensagem): void
    {
        parent::enviar($mensagem);
        echo '  -> enviada por push' . PHP_EOL;
    }
}
