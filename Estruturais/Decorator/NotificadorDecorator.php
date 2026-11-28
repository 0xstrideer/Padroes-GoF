<?php

declare(strict_types=1);

require_once __DIR__ . '/Notificador.php';

/**
 * Decorador base: envolve outro Notificador e repassa a chamada para ele.
 */
abstract class NotificadorDecorator implements Notificador
{
    public function __construct(protected Notificador $notificador)
    {
    }

    public function enviar(string $mensagem): void
    {
        $this->notificador->enviar($mensagem);
    }
}
