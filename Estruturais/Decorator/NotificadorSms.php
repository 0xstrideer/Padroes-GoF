<?php

declare(strict_types=1);

require_once __DIR__ . '/NotificadorDecorator.php';

class NotificadorSms extends NotificadorDecorator
{
    public function enviar(string $mensagem): void
    {
        parent::enviar($mensagem);
        echo '  -> enviada por SMS' . PHP_EOL;
    }
}
